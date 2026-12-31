/** News Category: API, permissions, and the columns of the list. */
import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "NewsCategory";

const setup: setup_type = {
    prefix,
    module_name: "news_category",
    store_prefix: "news_category",
    route_prefix: "NewsCategory",
    route_path: "news-category",

    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "news-category-view",
        details: "news-category-details",
        create: "news-category-create",
        edit: "news-category-edit",
        delete: "news-category-delete",
        import: "news-category-import",
    },

    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "news-categories",

    select_fields: [
        "id",
        "name",
        "parent_id",
        "color",
        "show_in_menu",
        "show_on_home",
        "display_order",
        "image",
        "description",
        "status",
        "slug",
        "created_at",
        "deleted_at",
    ],
    sort_by_cols: [
        "id",
        "name",
        "color",
        "show_in_menu",
        "show_on_home",
        "display_order",
        "status",
        "created_at",
    ],
    table_header_data: [
        "id",
        "name",
        "Under category",
        "show_in_menu",
        "show_on_home",
        "display_order",
        "status",
        "created_at",
    ],
    table_row_data: [
        "id",
        "name",
        "parent_id",
        "show_in_menu",
        "show_on_home",
        "display_order",
        "status",
        "created_at",
    ],
    quick_view_data: [
        "id",
        "name",
        "parent_id",
        "color",
        "show_in_menu",
        "show_on_home",
        "display_order",
        "image",
        "description",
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
