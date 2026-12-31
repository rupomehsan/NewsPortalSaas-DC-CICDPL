/** E-paper: API, permissions, and the columns of the list. */
import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "Epaper";

const setup: setup_type = {
    prefix,
    module_name: "epaper",
    store_prefix: "epaper",
    route_prefix: "Epaper",
    route_path: "epaper",

    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "epaper-view",
        details: "epaper-details",
        create: "epaper-create",
        edit: "epaper-edit",
        delete: "epaper-delete",
        import: "epaper-import",
    },

    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "epapers",

    select_fields: [
        "id",
        "title",
        "edition_date",
        "cover_image",
        "pdf_file",
        "status",
        "slug",
        "created_at",
        "deleted_at",
    ],
    sort_by_cols: [
        "id",
        "title",
        "edition_date",
        "pdf_file",
        "status",
        "created_at",
    ],
    table_header_data: [
        "id",
        "cover_image",
        "title",
        "edition_date",
        "status",
        "created_at",
    ],
    table_row_data: [
        "id",
        "cover_image",
        "title",
        "edition_date",
        "status",
        "created_at",
    ],
    quick_view_data: [
        "id",
        "title",
        "edition_date",
        "cover_image",
        "pdf_file",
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
