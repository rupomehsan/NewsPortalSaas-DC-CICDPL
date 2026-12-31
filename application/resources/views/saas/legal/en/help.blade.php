@extends('saas.legal._page')
@section('content')
<h2>Getting started</h2>
<ol>
    <li><a href="/signup">Sign up</a>, choose your portal's name and address, and enter the code we e-mail you.</li>
    <li>In the admin panel, add your logo and contact number under "Site settings", then your categories under "News categories" and the first story under "News".</li>
    <li>Choose Published in the box "State". With a later time in "Publish at" the story goes out by itself.</li>
    <li>Share the link of a story on your Facebook page. What readers write appears under "Reader messages".</li>
</ol>
<h2>Frequently asked questions</h2>
@if($domain_plans)
<p><b>Can I use my own domain?</b> Yes, {{ $domain_plans }}. Add it under Admin → "Custom domain" and set the DNS record shown there.</p>
@endif
<p><b>How do I pay?</b> Admin → "Billing and plan". Pay online (card/bKash), or use Send Money on bKash/Nagad and enter the Transaction ID.</p>
<p><b>What happens if I pay late?</b> The website stays on for {{ $grace_days }} days. After that it is paused, but all your data stays safe.</p>
<p><b>Can I download my data?</b> Yes, you can download all of it as JSON from the billing page.</p>
<h2>Support</h2>
<p>WhatsApp: {{ $whatsapp ?: '[add number]' }} · E-mail: {{ $email ?: '[add address]' }} · Hours: {{ $hours ?: '[for example 10 am – 8 pm]' }}</p>
@endsection
