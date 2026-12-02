import { createTaskStore } from "../task-store/TaskStoreFactory";

const taskList = document.querySelector(".task-list");

if (taskList) {
    const isGuestMode = document.body.dataset.guestMode === "true";

    if (isGuestMode) {
        const taskStore = createTaskStore();

        taskStore
            .getTasks()
            .then(async (tasks) => {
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
            })
            .catch((error) => {
                console.error("Failed to load guest tasks:", error);
            });
    }
}
