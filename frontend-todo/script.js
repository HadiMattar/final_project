// Get references to elements
const taskInput = document.getElementById('task-input');
const addTaskBtn = document.getElementById('add-task');
const taskList = document.getElementById('task-list');
const toggleModeBtn = document.getElementById('toggle-mode');

// Add event listener to "Add Task" button
addTaskBtn.addEventListener('click', addTask);

// Toggle between Light and Dark Mode
toggleModeBtn.addEventListener('click', () => {
  document.body.classList.toggle('dark-mode');
});
function updateTaskCount() {
  const count = document.querySelectorAll('#task-list li').length;
  document.getElementById('task-count').textContent = `Total tasks: ${count}`;
}
// Function to create and add a new task
function addTask() {
  const taskText = taskInput.value.trim();

  if (taskText === '') {
    alert('Please enter a task!');
    return;
  }

  const li = document.createElement('li');
  li.className = 'task-item';

  const span = document.createElement('span');
  span.textContent = taskText;

  const buttonGroup = document.createElement('div');
  buttonGroup.className = 'task-buttons';

  const completeBtn = document.createElement('button');
  completeBtn.textContent = '✔';
  completeBtn.addEventListener('click', () => {
    li.classList.toggle('completed');
  });

  const editBtn = document.createElement('button');
  editBtn.textContent = '✏';
  editBtn.addEventListener('click', () => {
    const newTask = prompt('Edit task:', span.textContent);
    if (newTask !== null && newTask.trim() !== '') {
      span.textContent = newTask.trim();
    }
  });

  const deleteBtn = document.createElement('button');
  deleteBtn.textContent = '🗑';
  deleteBtn.addEventListener('click', () => {
    taskList.removeChild(li);
    updateTaskCount(); 
  });

  buttonGroup.append(completeBtn, editBtn, deleteBtn);
  li.append(span, buttonGroup);
  taskList.appendChild(li);

  taskInput.value = '';
  updateTaskCount(); 
}
