/** Reporter: API, permissions, and the columns of the list. */
import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "Reporter";

const setup: setup_type = {
    prefix,
    module_name: "reporter",
    store_prefix: "reporter",
    route_prefix: "Reporter",
    route_path: "reporter",

    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "reporter-view",
        details: "reporter-details",
        create: "reporter-create",
        edit: "reporter-edit",
        delete: "reporter-delete",
        import: "reporter-import",
    },

    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "reporters",

    select_fields: [
        "id",
        "name",
        "designation",
        "photo",
        "phone",
        "email",
        "facebook",
        "twitter",
        "display_order",
        "bio",
        "status",
        "slug",
        "created_at",
        "deleted_at",
    ],
    sort_by_cols: [
        "id",
        "name",
        "designation",
        "phone",
        "email",
        "facebook",
        "twitter",
        "display_order",
        "status",
        "created_at",
    ],
    table_header_data: [
        "id",
        "photo",
        "name",
        "designation",
        "phone",
        "email",
        "display_order",
        "status",
        "created_at",
    ],
    table_row_data: [
        "id",
        "photo",
        "name",
        "designation",
        "phone",
        "email",
        "display_order",
        "status",
        "created_at",
    ],
    quick_view_data: [
        "id",
        "name",
        "designation",
        "photo",
        "phone",
        "email",
        "facebook",
        "twitter",
        "display_order",
        "bio",
        "status",
        "created_at",
    ],

    layout_title: prefix + " Management",
    page_title: `${prefix} Management`,
    all_page_title: "All " + prefix,
    details_page_title: "Details " + prefix,
    create_page_title: "Create " + prefix,
    edit_page_title: "Edit " + prefix,
};

export default setup;
