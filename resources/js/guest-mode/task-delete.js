import { createTaskStore } from "../task-store/TaskStoreFactory";

export function attachGuestDeleteHandlers() {
    const isGuestMode = document.body.dataset.guestMode === "true";

    if (!isGuestMode) {
        return;
    }

    const taskStore = createTaskStore();

    const deleteForms = document.querySelectorAll(
        '[data-guest-delete-form="true"]',
    );

    deleteForms.forEach((form) => {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const taskId = Number(form.dataset.taskId);

            if (Number.isNaN(taskId)) {
                return;
            }

            const confirmed = confirm(
                "Are you sure you want to delete this task?",
            );

            if (!confirmed) {
                return;
            }

            try {
                const result = await taskStore.deleteTask(taskId);

                const deletedTask = await taskStore.getTask(taskId);

                if (!deletedTask) {
                    console.error(
                        "Guest task could not be found after delete.",
                    );
                    return;
                }

                if (deletedTask.deleted_at === null) {
                    console.error("Guest task was not soft-deleted.");
                    return;
                }

                if (window.renderGuestTasks) {
                    await window.renderGuestTasks();
                }
            } catch (error) {
                console.error("Failed to delete guest task:", error);
            }
        });
    });
}
