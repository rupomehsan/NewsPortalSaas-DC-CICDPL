/** E-paper: list, form, bulk actions, import and export all come from the shared store. */
import { createCrudStore } from "@/shared/store/createStore";
import setup from "../setup";

export const epaper_store = createCrudStore(setup);
export const store = epaper_store;
export default epaper_store;
