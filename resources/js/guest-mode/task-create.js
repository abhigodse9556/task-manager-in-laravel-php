import { createTaskStore } from "../task-store/TaskStoreFactory";

const form = document.querySelector("#task-create-form");

if (form) {
    form.addEventListener("submit", async (event) => {
        const isGuestMode = document.body.dataset.guestMode === "true";

        // Let Laravel handle authenticated task creation normally.
        if (!isGuestMode) {
            return;
        }

        event.preventDefault();

        const taskStore = createTaskStore();

        const formData = new FormData(form);

        const taskData = {
            title: formData.get("title"),
            description: formData.get("description"),
            status: formData.get("status"),
            priority: formData.get("priority"),
            due_date_time: formData.get("due_date_time") || null,
        };

        try {
            await taskStore.createTask(taskData);
            window.location.href = "/guest/tasks";
        } catch (error) {
            console.error("Failed to create guest task:", error);
        }
    });
}
