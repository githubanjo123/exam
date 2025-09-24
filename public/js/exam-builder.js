// Global variables
let questionCounter = 0;
let questionsData = [];

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeExamBuilder();
    
    // Load existing questions if in edit mode
    if (window.existingQuestions && window.existingQuestions.length > 0) {
        loadExistingQuestions();
    }
});

function initializeExamBuilder() {
    // Event listeners
    document.getElementById('addQuestionBtn').addEventListener('click', toggleQuestionTypeMenu);
    document.getElementById('saveBtn').addEventListener('click', saveExam);
    
    // Question type menu events
    document.querySelectorAll('.question-type-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const type = this.dataset.type;
            showQuantityPanel(type);
        });
    });

    // Quantity panel events
    document.getElementById('confirmQuantity').addEventListener('click', function() {
        const type = document.getElementById('selectedTypeName').dataset.type;
        const quantity = parseInt(document.getElementById('questionQuantity').value);
        addMultipleQuestions(type, quantity);
        hideQuestionTypeMenu();
    });

    document.getElementById('cancelQuantity').addEventListener('click', function() {
        hideQuantityPanel();
    });

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#addQuestionBtn') && !e.target.closest('#questionTypeMenu')) {
            hideQuestionTypeMenu();
        }
    });

    // Subject selection handler
    document.getElementById('subjectId').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            // Auto-fill class information from data attributes
            console.log('Selected subject:', selectedOption.value);
        }
    });
}

function toggleQuestionTypeMenu() {
    const menu = document.getElementById('questionTypeMenu');
    menu.classList.toggle('hidden');
}

function hideQuestionTypeMenu() {
    document.getElementById('questionTypeMenu').classList.add('hidden');
    hideQuantityPanel();
}

function showQuantityPanel(type) {
    const typeInfo = {
        'multiple_choice': { icon: 'fas fa-list-ul', name: 'Multiple Choice', color: 'text-blue-600' },
        'true_false': { icon: 'fas fa-check-circle', name: 'True/False', color: 'text-green-600' },
        'enumeration': { icon: 'fas fa-list-ol', name: 'Enumeration', color: 'text-orange-600' },
        'essay': { icon: 'fas fa-file-alt', name: 'Essay', color: 'text-purple-600' }
    };

    const info = typeInfo[type];
    const iconElement = document.getElementById('selectedTypeIcon');
    const nameElement = document.getElementById('selectedTypeName');
    
    iconElement.className = `${info.icon} mr-2 ${info.color}`;
    nameElement.textContent = info.name;
    nameElement.dataset.type = type;
    
    // Reset quantity to 1
    document.getElementById('questionQuantity').value = 1;
    
    // Show quantity panel
    document.getElementById('quantityPanel').classList.remove('hidden');
}

function hideQuantityPanel() {
    document.getElementById('quantityPanel').classList.add('hidden');
}

function addMultipleQuestions(type, quantity) {
    for (let i = 0; i < quantity; i++) {
        addQuestion(type);
    }
    
    // Show success message
    showMessage(`Added ${quantity} ${getTypeLabel(type)} question${quantity > 1 ? 's' : ''}`, 'success');
}

function addQuestion(type) {
    questionCounter++;
    const questionId = `question_${questionCounter}`;
    
    let questionHtml = createQuestionHtml(type, questionId);

    // Hide no questions message
    document.getElementById('noQuestionsMessage').style.display = 'none';
    
    // Add question to container
    const questionsContainer = document.getElementById('questionsContainer');
    const questionDiv = document.createElement('div');
    questionDiv.className = 'question-card bg-white border border-gray-200 rounded-lg p-6 mb-4';
    questionDiv.dataset.questionId = questionId;
    questionDiv.dataset.questionType = type;
    questionDiv.innerHTML = questionHtml;
    
    questionsContainer.appendChild(questionDiv);
    
    // Add event listeners for this question
    addQuestionEventListeners(questionDiv);
    
    // Update counters
    updateQuestionNumbers();
    updateTotalPoints();
}

function createQuestionHtml(type, questionId) {
    const baseHeader = `
        <div class="flex justify-between items-start mb-4">
            <div class="flex items-center">
                <div class="drag-handle mr-3 text-gray-400 cursor-move">
                    <i class="fas fa-grip-vertical"></i>
                </div>
                <div>
                    <span class="question-number text-sm font-medium text-gray-600">Question 1</span>
                    <span class="ml-2 text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">${getTypeLabel(type)}</span>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <input type="number" class="question-points w-16 px-2 py-1 border border-gray-300 rounded text-sm" value="${getDefaultPoints(type)}" min="0" max="100">
                <span class="text-sm text-gray-600">pts</span>
                <button class="delete-question text-gray-400 hover:text-red-600" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;

    const questionTextArea = `
        <div class="mb-4">
            <textarea class="question-text w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                      placeholder="Enter your question here..." rows="2"></textarea>
        </div>
    `;

    switch(type) {
        case 'multiple_choice':
            return baseHeader + questionTextArea + `
                <div class="options-container space-y-2">
                    <div class="option-item flex items-center space-x-3">
                        <input type="radio" name="correct_answer_${questionId}" value="0" class="correct-answer">
                        <input type="text" class="option-text flex-1 px-3 py-2 border border-gray-300 rounded" placeholder="Option 1">
                        <button class="remove-option text-gray-400 hover:text-red-600" title="Remove option">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="option-item flex items-center space-x-3">
                        <input type="radio" name="correct_answer_${questionId}" value="1" class="correct-answer">
                        <input type="text" class="option-text flex-1 px-3 py-2 border border-gray-300 rounded" placeholder="Option 2">
                        <button class="remove-option text-gray-400 hover:text-red-600" title="Remove option">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="add-option text-blue-600 hover:text-blue-800 text-sm">
                        <i class="fas fa-plus mr-1"></i>Add Option
                    </button>
                </div>
            `;
        
        case 'true_false':
            return baseHeader + questionTextArea + `
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Correct Answer</label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="tf_answer_${questionId}" value="true" class="mr-2 correct-answer">
                            <span>True</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="tf_answer_${questionId}" value="false" class="mr-2 correct-answer">
                            <span>False</span>
                        </label>
                    </div>
                </div>
            `;
        
        case 'enumeration':
            return baseHeader + questionTextArea + `
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Correct Answers (one per line)</label>
                    <textarea class="correct-answers w-full px-3 py-2 border border-gray-300 rounded" 
                              placeholder="List the correct answers, one per line (e.g., Apple, Banana, Orange)..." rows="4"></textarea>
                    <p class="text-sm text-gray-500 mt-1">Students will need to provide these items in any order.</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Number of Expected Answers</label>
                    <input type="number" class="expected-count w-20 px-2 py-1 border border-gray-300 rounded" value="3" min="1" max="20">
                    <span class="text-sm text-gray-500 ml-2">How many items should students list?</span>
                </div>
            `;
        
        case 'essay':
            return baseHeader + questionTextArea + `
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Grading Rubric (Optional)</label>
                    <textarea class="grading-rubric w-full px-3 py-2 border border-gray-300 rounded" 
                              placeholder="Define the grading criteria and point distribution..." rows="4"></textarea>
                </div>
            `;
        
        default:
            return baseHeader + questionTextArea;
    }
}

function getTypeLabel(type) {
    const labels = {
        'multiple_choice': 'Multiple Choice',
        'true_false': 'True/False',
        'enumeration': 'Enumeration',
        'essay': 'Essay'
    };
    return labels[type] || type;
}

function getDefaultPoints(type) {
    const points = {
        'multiple_choice': 1,
        'true_false': 1,
        'enumeration': 5,
        'essay': 10
    };
    return points[type] || 1;
}

function addQuestionEventListeners(questionDiv) {
    // Delete question
    questionDiv.querySelector('.delete-question').addEventListener('click', function() {
        if (confirm('Are you sure you want to delete this question?')) {
            questionDiv.remove();
            updateQuestionNumbers();
            updateTotalPoints();
            
            // Show no questions message if no questions left
            const questionsContainer = document.getElementById('questionsContainer');
            if (questionsContainer.querySelectorAll('.question-card').length === 0) {
                document.getElementById('noQuestionsMessage').style.display = 'block';
            }
        }
    });

    // Points change
    questionDiv.querySelector('.question-points').addEventListener('input', updateTotalPoints);

    // Add option for multiple choice
    const addOptionBtn = questionDiv.querySelector('.add-option');
    if (addOptionBtn) {
        addOptionBtn.addEventListener('click', function() {
            addOptionToQuestion(questionDiv);
        });
    }

    // Remove option events
    questionDiv.querySelectorAll('.remove-option').forEach(btn => {
        btn.addEventListener('click', function() {
            const optionItem = btn.closest('.option-item');
            const optionsContainer = optionItem.parentElement;
            
            if (optionsContainer.children.length > 2) {
                optionItem.remove();
            }
        });
    });
}

function addOptionToQuestion(questionDiv) {
    const optionsContainer = questionDiv.querySelector('.options-container');
    const questionId = questionDiv.dataset.questionId;
    const optionIndex = optionsContainer.children.length;
    
    const optionDiv = document.createElement('div');
    optionDiv.className = 'option-item flex items-center space-x-3';
    optionDiv.innerHTML = `
        <input type="radio" name="correct_answer_${questionId}" value="${optionIndex}" class="correct-answer">
        <input type="text" class="option-text flex-1 px-3 py-2 border border-gray-300 rounded" placeholder="Option ${optionIndex + 1}">
        <button class="remove-option text-gray-400 hover:text-red-600" title="Remove option">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    optionsContainer.appendChild(optionDiv);
    
    // Add remove event listener
    optionDiv.querySelector('.remove-option').addEventListener('click', function() {
        const optionsContainer = optionDiv.parentElement;
        if (optionsContainer.children.length > 2) {
            optionDiv.remove();
        }
    });
}

function updateQuestionNumbers() {
    const questions = document.querySelectorAll('.question-card');
    questions.forEach((question, index) => {
        const numberSpan = question.querySelector('.question-number');
        if (numberSpan) {
            numberSpan.textContent = `Question ${index + 1}`;
        }
    });
    
    document.getElementById('questionCount').textContent = questions.length;
}

function updateTotalPoints() {
    const pointInputs = document.querySelectorAll('.question-points');
    let total = 0;
    
    pointInputs.forEach(input => {
        total += parseInt(input.value) || 0;
    });
    
    document.getElementById('totalPoints').textContent = total;
}

function collectExamData() {
    const examData = {
        title: document.getElementById('examTitle').value,
        description: document.getElementById('examDescription').value,
        subject_id: document.getElementById('subjectId').value,
        exam_type: document.getElementById('examType').value,
        time_limit: document.getElementById('time_limit').value,
        start_date: document.getElementById('start_date').value,
        end_date: document.getElementById('end_date').value,
        is_active: document.getElementById('is_active').checked,
        instructions: document.getElementById('instructions').value,
        questions: []
    };

    // Get selected subject data
    const subjectSelect = document.getElementById('subjectId');
    const selectedOption = subjectSelect.options[subjectSelect.selectedIndex];
    if (selectedOption.value) {
        examData.year_level = selectedOption.dataset.year;
        examData.section = selectedOption.dataset.section;
        examData.academic_year = selectedOption.dataset.academicYear;
        examData.semester = selectedOption.dataset.semester;
    }

    // Collect questions data
    const questions = document.querySelectorAll('.question-card');
    questions.forEach((question, index) => {
        const questionData = {
            order_index: index,
            question_type: question.dataset.questionType,
            question_text: question.querySelector('.question-text').value,
            points: parseInt(question.querySelector('.question-points').value) || 0,
            options: []
        };

        // Collect options for multiple choice
        if (question.dataset.questionType === 'multiple_choice') {
            const options = question.querySelectorAll('.option-item');
            const correctAnswer = question.querySelector('input[type="radio"]:checked');
            
            options.forEach((option, optionIndex) => {
                const optionText = option.querySelector('.option-text').value;
                const isCorrect = correctAnswer && correctAnswer.value == optionIndex;
                
                questionData.options.push({
                    option_text: optionText,
                    is_correct: isCorrect,
                    order_index: optionIndex
                });
            });
        }

        // Handle other question types
        if (question.dataset.questionType === 'true_false') {
            const correctAnswer = question.querySelector('input[type="radio"]:checked');
            questionData.correct_answer = correctAnswer ? correctAnswer.value : null;
        }

        examData.questions.push(questionData);
    });

    return examData;
}

function saveExam() {
    // Get exam data
    const examData = collectExamData();
    
    console.log('Exam data to save:', examData); // Debug log
    
    if (!examData.title || !examData.subject_id) {
        showMessage('Please fill in exam title and select a subject', 'error');
        return;
    }
    
    if (examData.questions.length === 0) {
        showMessage('Please add at least one question', 'error');
        return;
    }

    // Show loading
    const saveBtn = document.getElementById('saveBtn');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
    saveBtn.disabled = true;

    // Send to server
    fetch(window.location.pathname.replace('/create-exam', '/save-exam'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(examData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Exam saved successfully!', 'success');
            setTimeout(() => {
                window.location.href = window.location.pathname.replace('/create-exam', '/dashboard');
            }, 3000);
        } else {
            showMessage(data.message || 'Failed to save exam', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred while saving the exam', 'error');
    })
    .finally(() => {
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
    });
}

function showMessage(message, type) {
    const messageContainer = document.getElementById('messageContainer');
    const messageDiv = document.createElement('div');
    
    const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    
    messageDiv.className = `${bgColor} text-white px-6 py-3 rounded-lg shadow-lg mb-4`;
    messageDiv.innerHTML = `
        <div class="flex items-center justify-between">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    messageContainer.appendChild(messageDiv);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (messageDiv.parentElement) {
            messageDiv.remove();
        }
    }, 5000);
}

function loadExistingQuestions() {
    console.log('Loading existing questions:', window.existingQuestions);
    
    // Hide no questions message
    const noQuestionsMsg = document.getElementById('noQuestionsMessage');
    if (noQuestionsMsg) {
        noQuestionsMsg.style.display = 'none';
    }
    
    window.existingQuestions.forEach(function(questionData, index) {
        questionCounter++;
        const questionId = `question_${questionCounter}`;
        
        // Create question HTML
        let questionHtml = createQuestionHtml(questionData.question_type, questionId);
        
        // Create question div
        const questionDiv = document.createElement('div');
        questionDiv.className = 'question-card bg-white border border-gray-200 rounded-xl p-6 mb-6';
        questionDiv.dataset.questionId = questionId;
        questionDiv.dataset.questionType = questionData.question_type;
        questionDiv.innerHTML = questionHtml;
        
        // Add to container
        document.getElementById('questionsContainer').appendChild(questionDiv);
        
        // Fill in the existing data
        const questionTextInput = questionDiv.querySelector('.question-text');
        const questionPointsInput = questionDiv.querySelector('.question-points');
        
        if (questionTextInput) questionTextInput.value = questionData.question_text || '';
        if (questionPointsInput) questionPointsInput.value = questionData.points || 1;
        
        // Handle options for multiple choice questions
        if (questionData.question_type === 'multiple_choice' && questionData.options && questionData.options.length > 0) {
            const optionsContainer = questionDiv.querySelector('.options-container');
            if (optionsContainer) {
                optionsContainer.innerHTML = ''; // Clear default options
                
                questionData.options.forEach(function(option, optionIndex) {
                    const optionDiv = document.createElement('div');
                    optionDiv.className = 'option-item flex items-center space-x-3 mb-3';
                    optionDiv.innerHTML = `
                        <input type="radio" name="correct_answer_${questionId}" value="${optionIndex}" 
                               class="correct-answer" ${option.is_correct ? 'checked' : ''}>
                        <input type="text" class="option-text flex-1 px-3 py-2 border border-gray-300 rounded-lg" 
                               placeholder="Option ${optionIndex + 1}" value="${option.option_text || ''}">
                        <button type="button" class="remove-option text-gray-400 hover:text-red-600 p-2" title="Remove option">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    optionsContainer.appendChild(optionDiv);
                    
                    // Add remove option event listener
                    optionDiv.querySelector('.remove-option').addEventListener('click', function() {
                        if (optionsContainer.children.length > 2) {
                            optionDiv.remove();
                            updateOptionNumbers(optionsContainer, questionId);
                        }
                    });
                });
            }
        }
        
        // Handle true/false questions
        if (questionData.question_type === 'true_false') {
            // Set correct answer if available
            if (questionData.correct_answer !== undefined) {
                const correctAnswerSelect = questionDiv.querySelector('.true-false-answer');
                if (correctAnswerSelect) {
                    correctAnswerSelect.value = questionData.correct_answer;
                }
            }
        }
        
        // Handle enumeration questions
        if (questionData.question_type === 'enumeration') {
            if (questionData.correct_answer) {
                const answersTextarea = questionDiv.querySelector('.enumeration-answers');
                if (answersTextarea) {
                    answersTextarea.value = questionData.correct_answer;
                }
            }
            if (questionData.expected_count) {
                const expectedCountInput = questionDiv.querySelector('.expected-count');
                if (expectedCountInput) {
                    expectedCountInput.value = questionData.expected_count;
                }
            }
        }
        
        // Add event listeners to the question
        addQuestionEventListeners(questionDiv);
    });
    
    // Update counters
    updateQuestionNumbers();
    updateTotalPoints();
    
    console.log('Loaded', window.existingQuestions.length, 'existing questions');
}
