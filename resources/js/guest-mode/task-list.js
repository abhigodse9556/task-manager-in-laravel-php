import { createTaskStore } from "../task-store/TaskStoreFactory";

const taskList = document.querySelector(".task-list");

if (taskList) {
    const isGuestMode = document.body.dataset.guestMode === "true";

    if (isGuestMode) {
        const taskStore = createTaskStore();

        taskStore
            .getTasks()
            .then((tasks) => {
                console.log("Guest tasks:", tasks);
            })
            .catch((error) => {
                console.error("Failed to load guest tasks:", error);
            });
    }
}
