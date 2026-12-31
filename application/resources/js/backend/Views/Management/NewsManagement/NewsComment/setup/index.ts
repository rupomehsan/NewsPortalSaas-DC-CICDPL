/** News Comment: API, permissions, and the columns of the list. */
import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "NewsComment";

const setup: setup_type = {
    prefix,
    module_name: "news_comment",
    store_prefix: "news_comment",
    route_prefix: "NewsComment",
    route_path: "news-comment",

    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "news-comment-view",
        details: "news-comment-details",
        create: "news-comment-create",
        edit: "news-comment-edit",
        delete: "news-comment-delete",
        import: "news-comment-import",
    },

    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "news-comments",

    select_fields: [
        "id",
        "news_id",
        "name",
        "email",
        "comment_status",
        "comment",
        "status",
        "slug",
        "created_at",
        "deleted_at",
    ],
    sort_by_cols: [
        "id",
        "name",
        "email",
        "comment_status",
        "status",
        "created_at",
    ],
    table_header_data: [
        "id",
        "News",
        "name",
        "comment",
        "State",
        "created_at",
    ],
    table_row_data: [
        "id",
        "news_id",
        "name",
        "comment",
        "comment_status",
        "created_at",
    ],
    quick_view_data: [
        "id",
        "news_id",
        "name",
        "email",
        "comment_status",
        "comment",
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
