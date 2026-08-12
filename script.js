document.addEventListener('DOMContentLoaded', () => {

    // ------------------------------------------
    //  Personalised Welcome Message 
    // ------------------------------------------
    function handleWelcomeMessage() {
        const heroHeading = document.querySelector('.hero-text-content h1');

        if (heroHeading) {
        // Uncomment the line below if you want to clear saved names during testing:
        // localStorage.removeItem('libraryUserName');

        let userName = localStorage.getItem('libraryUserName');

        if (!userName) {
            try {
                // Attempts to prompt the user
                userName = prompt('Welcome to The Moonlit Library! What is your name?');
            } catch (e) {
                console.warn("prompt() is blocked by browser environment. Using fallback.");
                userName = "Reader";
            }

            if (userName && userName.trim() !== '') {
                userName = userName.trim();
                localStorage.setItem('libraryUserName', userName);
            } else {
                userName = "Reader";
            }
        }

        heroHeading.textContent = `Welcome, ${userName}, to The Moonlit Library!`;
    }
    }

    // ------------------------------------------
    //  Form Validation 
    // Works on Login, Signup, and Contact forms!
    // ------------------------------------------
    function handleFormValidation() {
        const forms = document.querySelectorAll('form');

        forms.forEach((form) => {
            form.addEventListener('submit', (event) => {
                let isValid = true;
                const requiredInputs = form.querySelectorAll('input[required], select[required], textarea[required]');

                // Clear previous errors
                const existingError = form.querySelector('.js-error-message');
                if (existingError) {
                    existingError.remove();
                }

                // Check text/email/password/textarea fields
                requiredInputs.forEach((input) => {
                    input.style.borderColor = '';

                    if (!input.value.trim()) {
                        isValid = false;
                        input.style.borderColor = '#ff4d4d'; // Red highlight for empty required fields
                    }
                });

                // Check radio button groups (e.g., gender in signup.html)
                const radioGroups = form.querySelectorAll('.radio-group');
                radioGroups.forEach((group) => {
                    const radios = group.querySelectorAll('input[type="radio"]');
                    const isChecked = Array.from(radios).some(r => r.checked);
                    if (radios.length > 0 && !isChecked) {
                        isValid = false;
                    }
                });

                if (!isValid) {
                    event.preventDefault(); // Stop form submission

                    const errorMessage = document.createElement('p');
                    errorMessage.className = 'js-error-message';
                    errorMessage.textContent = '⚠️ Please complete all required fields before submitting.';
                    errorMessage.style.color = '#ff4d4d';
                    errorMessage.style.fontWeight = 'bold';
                    errorMessage.style.marginTop = '1rem';
                    errorMessage.style.textAlign = 'center';

                    form.appendChild(errorMessage);
                }
            });
        });
    }

    // ------------------------------------------
    // Dynamic Theme Toggle 
    // ------------------------------------------
    function setupThemeToggle() {
        const navContainer = document.querySelector('.navbar');

        if (navContainer) {
            const themeBtn = document.createElement('button');
            themeBtn.id = 'theme-toggle-btn';
            themeBtn.textContent = '🌙 Theme';
            themeBtn.style.marginLeft = '1rem';
            themeBtn.style.fontSize = '0.85rem';
            themeBtn.style.padding = '0.4rem 0.8rem';
            themeBtn.style.cursor = 'pointer';
            themeBtn.style.borderRadius = '5px';

            navContainer.appendChild(themeBtn);

            themeBtn.addEventListener('click', () => {
                document.body.classList.toggle('light-theme-mode');

                if (document.body.classList.contains('light-theme-mode')) {
                    // Light mode theme
                    document.body.style.backgroundColor = '#ffd9da';
                    document.body.style.color = '#1b2021';
                    themeBtn.textContent = '☀️ Light';
                } else {
                    // Deeper dark mode (rich midnight charcoal)
                    document.body.style.backgroundColor = '#121516';
                    document.body.style.color = '#ffd9da';
                    themeBtn.textContent = '🌙 Dark';
                }
            });
        }
    }

    // ------------------------------------------
    //  Book Card Interactivity (index.html)
    // ------------------------------------------
    function setupCardInteractivity() {
        const bookCards = document.querySelectorAll('[class^="book-card-"]');

        bookCards.forEach((card) => {
            const button = card.querySelector('button');

            if (button) {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    
                    const bookTitle = card.querySelector('h3') ? card.querySelector('h3').textContent : 'this book';
                    
                    try {
                        alert(`📖 "${bookTitle}" has been added to your reading queue!`);
                    } catch (err) {
                        console.log(`Added ${bookTitle} to queue.`);
                    }

                    let extraInfo = card.querySelector('.extra-book-info');
                    if (!extraInfo) {
                        extraInfo = document.createElement('p');
                        extraInfo.className = 'extra-book-info';
                        extraInfo.textContent = 'Status: Available in Digital Library ✓';
                        extraInfo.style.fontSize = '0.85rem';
                        extraInfo.style.color = '#28a745';
                        extraInfo.style.marginTop = '0.5rem';
                        card.insertBefore(extraInfo, button);
                        button.textContent = 'Added';
                    } else {
                        extraInfo.remove();
                        button.textContent = 'Read Now';
                    }
                });
            }
        });
    }

    // ------------------------------------------
    //  Dynamic Table Filter (browse.html)
    // ------------------------------------------
    function setupGenreFilter() {
        const genreSelect = document.querySelector('select');
        const tableRows = document.querySelectorAll('table tr');

        if (genreSelect && tableRows.length > 0) {
            genreSelect.addEventListener('change', (e) => {
                const selectedGenre = e.target.value.toLowerCase();

                tableRows.forEach((row, index) => {
                    if (index === 0) return; // Skip header row

                    const genreCell = row.cells[0].textContent.toLowerCase();
                    if (selectedGenre === 'all genres' || genreCell.includes(selectedGenre)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    }

    // Initialise all handlers
    handleWelcomeMessage();
    handleFormValidation();
    setupThemeToggle();
    setupCardInteractivity();
    setupGenreFilter();
});