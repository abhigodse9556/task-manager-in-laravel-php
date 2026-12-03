import { LaravelTaskStore } from "./LaravelTaskStore";
import { IndexedDBTaskStore } from "./IndexedDBTaskStore";

export function createTaskStore() {
    const isAuthenticated = document.body.dataset.authenticated === "true";

    const isGuestMode = document.body.dataset.guestMode === "true";

    if (isAuthenticated) {
        return new LaravelTaskStore();
    }

    if (isGuestMode) {
        return new IndexedDBTaskStore();
    }

    return null;
}
