let totalSteps = 0;
let stepGoal = 5000; 

function addSteps() {
    const stepsInput = document.getElementById('stepsInput');
    const steps = parseInt(stepsInput.value);
    if (!isNaN(steps)) {
        totalSteps += steps;
        updateProgressBar();
        stepsInput.value = '';
    }
}

function setGoal() {
    const newGoal = prompt('Enter your new step goal:');
    if (newGoal !== null && !isNaN(newGoal) && parseInt(newGoal) > 0) {
        stepGoal = parseInt(newGoal);
        document.getElementById('stepGoal').innerText = stepGoal;
        updateProgressBar();
    }
}

function updateProgressBar() {
    const progress = (totalSteps / stepGoal) * 100;
    const progressBar = document.getElementById('progressBar');
    progressBar.style.width = progress + '%';
}