import { createTaskStore } from "../task-store/TaskStoreFactory";

const form = document.querySelector("#task-edit-form");

if (form) {
    const isGuestMode = document.body.dataset.guestMode === "true";

    if (isGuestMode) {
        const taskId = Number(form.dataset.taskId);

        const taskStore = createTaskStore();

        taskStore
            .getTask(taskId)
            .then((task) => {
                if (!task) {
                    console.error("Guest task not found:", taskId);

                    return;
                }

                document.querySelector("#title").value = task.title ?? "";

                document.querySelector("#description").value =
                    task.description ?? "";

                document.querySelector("#status").value =
                    task.status ?? "Pending";

                document.querySelector("#priority").value =
                    task.priority ?? "Medium";

                document.querySelector("#due_date_time").value =
                    task.due_date_time
                        ? formatDateTimeLocal(task.due_date_time)
                        : "";
            })
            .catch((error) => {
                console.error("Failed to load guest task:", error);
            });

        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const formData = new FormData(form);

            const taskData = {
                title: formData.get("title"),

                description: formData.get("description"),

                status: formData.get("status"),

                priority: formData.get("priority"),

                due_date_time: formData.get("due_date_time") || null,
            };

            try {
                await taskStore.updateTask(taskId, taskData);

                window.location.href = `/guest/tasks/${taskId}`;
            } catch (error) {
                console.error("Failed to update guest task:", error);
            }
        });
    }
}

/*
 * Convert an IndexedDB ISO datetime value
 * into the format required by datetime-local.
 */
function formatDateTimeLocal(value) {
    const date = new Date(value);

    const year = date.getFullYear();

    const month = String(date.getMonth() + 1).padStart(2, "0");

    const day = String(date.getDate()).padStart(2, "0");

    const hours = String(date.getHours()).padStart(2, "0");

    const minutes = String(date.getMinutes()).padStart(2, "0");

    return `${year}-${month}-${day}T${hours}:${minutes}`;
}
