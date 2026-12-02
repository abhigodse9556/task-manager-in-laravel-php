import { createTaskStore } from "../task-store/TaskStoreFactory";

const guestTaskDetails = document.querySelector("#guest-task-details");

if (guestTaskDetails) {
    const taskId = Number(guestTaskDetails.dataset.taskId);

    const taskStore = createTaskStore();

    taskStore
        .getTask(taskId)
        .then(async (task) => {
            if (!task) {
                guestTaskDetails.innerHTML = `
                    <p>Task not found.</p>
                `;

                return;
            }

            const response = await fetch(`/guest/tasks/${taskId}/render`, {
                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    Accept: "text/html",

                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute("content"),
                },

                body: JSON.stringify(task),
            });

            if (!response.ok) {
                throw new Error("Failed to render guest task.");
            }

            const html = await response.text();

            guestTaskDetails.outerHTML = html;
        })
        .catch((error) => {
            console.error("Failed to load guest task:", error);

            guestTaskDetails.innerHTML = `
                <p>Failed to load task.</p>
            `;
        });
}
