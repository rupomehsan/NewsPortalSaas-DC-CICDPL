<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel as Audit;
use Modules\Management\SaaSManagement\PlatformGuide\Database\Models\Model as Guide;

/** Platform admin: instructions and videos the shops see under "Help & guides", chosen per package. */
class GuideAdminController extends BaseController
{
    public function index(Request $request)
    {
        $package = $request->input('status');
        $guides  = Guide::orderBy('sort_order')->orderBy('id')
            ->when($request->input('search'), fn ($q, $s) => $q->where(fn ($q) => $q->where('title->bn', 'like', "%{$s}%")->orWhere('title->en', 'like', "%{$s}%")))
            ->when(in_array($package, self::packages(), true), fn ($q) => $q->whereJsonContains('packages', $package))
            ->when($package === 'hidden', fn ($q) => $q->where('is_published', false));

        return entityResponse($guides->paginate(min(100, max(1, (int) $request->input('limit', 10))))->toArray() + [
            'counts' => collect(self::packages())->mapWithKeys(fn ($p) => [$p => Guide::whereJsonContains('packages', $p)->count()])->all()
                + ['hidden' => Guide::where('is_published', false)->count()],
        ]);
    }

    public function show(int $id)
    {
        return entityResponse(Guide::findOrFail($id));
    }

    public function store(Request $request)
    {
        $guide = Guide::create($this->validated($request));
        $this->audit($request, 'guide.create', $guide);

        return messageResponse('Saved', $guide, 201);
    }

    public function update(Request $request, int $id)
    {
        $guide = Guide::findOrFail($id);
        $guide->update($this->validated($request));
        $this->audit($request, 'guide.update', $guide);

        return messageResponse('Saved', $guide);
    }

    public function destroy(Request $request, int $id)
    {
        $guide = Guide::findOrFail($id);
        $guide->delete();
        $this->audit($request, 'guide.delete', $guide);

        return messageResponse('Deleted');
    }

    private static function packages(): array
    {
        return array_keys(config('packages.packages'));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'section'      => ['required', Rule::in(Guide::SECTIONS)],
            'title.bn'     => 'nullable|required_without:title.en|string|max:150',
            'title.en'     => 'nullable|string|max:150',
            'body.bn'      => 'nullable|string|max:20000',
            'body.en'      => 'nullable|string|max:20000',
            'video_url'    => ['nullable', 'url:http,https', 'max:300', Rule::requiredIf(!$request->filled('body.bn') && !$request->filled('body.en'))],
            'packages'     => 'required|array|min:1',
            'packages.*'   => [Rule::in(self::packages())],
            'is_published' => 'boolean',
            'sort_order'   => 'nullable|integer|min:0|max:100000',
        ], [
            'title.bn.required_without' => 'Write the title in at least one language.',
            'video_url.required'        => 'Write the instructions or add a video link.',
            'packages.required'         => 'Choose at least one package.',
        ]);

        return ['packages' => array_values(array_unique($data['packages'])), 'sort_order' => (int) ($data['sort_order'] ?? 0), 'body' => $data['body'] ?? null] + $data;
    }

    private function audit(Request $request, string $action, Guide $guide): void
    {
        Audit::record($request->user('sanctum')->id, $action, null, ['guide' => $guide->id, 'title' => $guide->title['bn'] ?? $guide->title['en'] ?? '']);
    }
}
