import "./profile";
import "./tasks";
import "./navbar";
import "./guest-mode/task-create";
import "./guest-mode/task-list";
import "./guest-mode/task-show";
import "./guest-mode/task-edit";
import "./guest-mode/task-bin";

import { createTaskStore } from "./task-store/TaskStoreFactory";

const taskStore = createTaskStore();

if (document.querySelector('.tf-home')) {
    import('./homepage');
}
