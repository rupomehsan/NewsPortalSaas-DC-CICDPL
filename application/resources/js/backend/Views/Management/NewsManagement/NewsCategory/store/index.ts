/** News Category: list, form, bulk actions, import and export all come from the shared store. */
import { createCrudStore } from "@/shared/store/createStore";
import setup from "../setup";

export const news_category_store = createCrudStore(setup);
export const store = news_category_store;
export default news_category_store;
