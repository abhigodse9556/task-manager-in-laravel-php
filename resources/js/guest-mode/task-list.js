import { createTaskStore } from "../task-store/TaskStoreFactory";
import { attachGuestDeleteHandlers } from "./task-delete";

const tasksIndexPage = document.querySelector('[data-page="tasks-index"]');

if (tasksIndexPage && document.body.dataset.guestMode === "true") {
    const taskStore = createTaskStore();

    async function renderGuestTasks() {
        try {
            const taskList = tasksIndexPage.querySelector(".task-list");

            if (!taskList) {
                console.error("Guest task list not found.");
                return;
            }

            const tasks = await taskStore.getTasks();

            const response = await fetch("/guest/tasks/render", {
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
                }),
            });

            if (!response.ok) {
                throw new Error("Failed to render guest tasks.");
            }

            const html = await response.text();

            taskList.outerHTML = html;

            attachGuestDeleteHandlers();
        } catch (error) {
            console.error("Failed to load guest tasks:", error);
        }
    }

    window.renderGuestTasks = renderGuestTasks;

    renderGuestTasks();
}
