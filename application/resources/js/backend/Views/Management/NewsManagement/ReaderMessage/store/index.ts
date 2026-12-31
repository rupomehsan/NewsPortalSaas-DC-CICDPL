/** Reader Message: list, form, bulk actions, import and export all come from the shared store. */
import { createCrudStore } from "@/shared/store/createStore";
import setup from "../setup";

export const reader_message_store = createCrudStore(setup);
export const store = reader_message_store;
export default reader_message_store;
