/** Advertisement: list, form, bulk actions, import and export all come from the shared store. */
import { createCrudStore } from "@/shared/store/createStore";
import setup from "../setup";

export const advertisement_store = createCrudStore(setup);
export const store = advertisement_store;
export default advertisement_store;
