/** Advertisement: API, permissions, and the columns of the list. */
import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "Advertisement";

const setup: setup_type = {
    prefix,
    module_name: "advertisement",
    store_prefix: "advertisement",
    route_prefix: "Advertisement",
    route_path: "advertisement",

    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "advertisement-view",
        details: "advertisement-details",
        create: "advertisement-create",
        edit: "advertisement-edit",
        delete: "advertisement-delete",
        import: "advertisement-import",
    },

    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "advertisements",

    select_fields: [
        "id",
        "title",
        "placement",
        "image",
        "link",
        "start_date",
        "end_date",
        "display_order",
        "clicks",
        "status",
        "slug",
        "created_at",
        "deleted_at",
    ],
    sort_by_cols: [
        "id",
        "title",
        "placement",
        "link",
        "start_date",
        "end_date",
        "display_order",
        "clicks",
        "status",
        "created_at",
    ],
    table_header_data: [
        "id",
        "image",
        "title",
        "placement",
        "start_date",
        "end_date",
        "clicks",
        "status",
    ],
    table_row_data: [
        "id",
        "image",
        "title",
        "placement",
        "start_date",
        "end_date",
        "clicks",
        "status",
    ],
    quick_view_data: [
        "id",
        "title",
        "placement",
        "image",
        "link",
        "start_date",
        "end_date",
        "display_order",
        "clicks",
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
