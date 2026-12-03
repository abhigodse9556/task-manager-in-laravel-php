import { createTaskStore } from "../task-store/TaskStoreFactory";
import { attachGuestBinActionHandlers } from "./task-bin-actions";

if (document.body.dataset.guestMode === "true") {
    const taskStore = createTaskStore();

    async function renderGuestBin() {
        try {
            const taskList = document.querySelector(".task-list");

            if (!taskList) {
                return;
            }

            const tasks = await taskStore.getDeletedTasks();

            const response = await fetch("/guest/tasks/bin/render", {
                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    Accept: "text/html",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute("content"),
                },

                body: JSON.stringify({
                    tasks: tasks,
                    bin: true,
                }),
            });

            if (!response.ok) {
                throw new Error("Failed to render guest bin.");
            }

            const html = await response.text();

            taskList.outerHTML = html;

            attachGuestBinActionHandlers();
        } catch (error) {
            console.error("Failed to load guest bin:", error);
        }
    }

    window.renderGuestBin = renderGuestBin;

    renderGuestBin();
}
