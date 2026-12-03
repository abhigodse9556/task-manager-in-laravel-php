import { createTaskStore } from "../task-store/TaskStoreFactory";

export function attachGuestBinActionHandlers() {
    const isGuestMode = document.body.dataset.guestMode === "true";

    if (!isGuestMode) {
        return;
    }

    const taskStore = createTaskStore();

    const restoreForms = document.querySelectorAll(
        '[data-guest-restore-form="true"]',
    );

    restoreForms.forEach((form) => {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const taskId = Number(form.dataset.taskId);

            if (Number.isNaN(taskId)) {
                return;
            }

            const confirmed = confirm(
                "Are you sure you want to restore this task?",
            );

            if (!confirmed) {
                return;
            }

            try {
                await taskStore.restoreTask(taskId);

                if (window.renderGuestBin) {
                    await window.renderGuestBin();
                }
            } catch (error) {
                console.error("Failed to restore guest task:", error);
            }
        });
    });

    const forceDeleteForms = document.querySelectorAll(
        '[data-guest-force-delete-form="true"]',
    );

    forceDeleteForms.forEach((form) => {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const taskId = Number(form.dataset.taskId);

            if (Number.isNaN(taskId)) {
                return;
            }

            const confirmed = confirm(
                "Are you sure you want to permanently delete this task?",
            );

            if (!confirmed) {
                return;
            }

            try {
                await taskStore.permanentlyDeleteTask(taskId);

                if (window.renderGuestBin) {
                    await window.renderGuestBin();
                }
            } catch (error) {
                console.error(
                    "Failed to permanently delete guest task:",
                    error,
                );
            }
        });
    });
}
