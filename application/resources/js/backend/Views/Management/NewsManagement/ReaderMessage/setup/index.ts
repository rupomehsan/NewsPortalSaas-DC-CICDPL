/** Reader Message: API, permissions, and the columns of the list. */
import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "ReaderMessage";

const setup: setup_type = {
    prefix,
    module_name: "reader_message",
    store_prefix: "reader_message",
    route_prefix: "ReaderMessage",
    route_path: "reader-message",

    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "reader-message-view",
        details: "reader-message-details",
        create: "reader-message-create",
        edit: "reader-message-edit",
        delete: "reader-message-delete",
        import: "reader-message-import",
    },

    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "reader-messages",

    select_fields: [
        "id",
        "name",
        "phone",
        "email",
        "message_type",
        "message_status",
        "message",
        "note",
        "status",
        "slug",
        "created_at",
        "deleted_at",
    ],
    sort_by_cols: [
        "id",
        "name",
        "phone",
        "email",
        "message_type",
        "message_status",
        "note",
        "status",
        "created_at",
    ],
    table_header_data: [
        "id",
        "name",
        "phone",
        "email",
        "About",
        "State",
        "created_at",
    ],
    table_row_data: [
        "id",
        "name",
        "phone",
        "email",
        "message_type",
        "message_status",
        "created_at",
    ],
    quick_view_data: [
        "id",
        "name",
        "phone",
        "email",
        "message_type",
        "message_status",
        "message",
        "note",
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
