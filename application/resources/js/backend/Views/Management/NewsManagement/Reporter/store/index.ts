/** Reporter: list, form, bulk actions, import and export all come from the shared store. */
import { createCrudStore } from "@/shared/store/createStore";
import setup from "../setup";

export const reporter_store = createCrudStore(setup);
export const store = reporter_store;
export default reporter_store;
