document.addEventListener('DOMContentLoaded', () => {
    const toast = document.querySelector('[data-toast]');
    if (toast) {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(10px)';
        }, 3200);
        setTimeout(() => toast.remove(), 3800);
    }

    const editToggle = document.querySelector('[data-edit-toggle]');
    const editContainer = document.querySelector('[data-edit-container]');
    const editLabel = document.querySelector('[data-edit-label]');

    if (editToggle && editContainer && editLabel) {
        editToggle.addEventListener('click', () => {
            editContainer.classList.toggle('edit-locked');
            const locked = editContainer.classList.contains('edit-locked');
            editLabel.textContent = locked ? 'Edit Student Data' : 'Lock Student Data';
        });
    }

    const aiForm = document.querySelector('[data-ai-form]');
    if (aiForm) {
        aiForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const resultBox = document.querySelector('[data-ai-result]');
            const button = aiForm.querySelector('button[type="submit"]');
            const formData = new FormData(aiForm);

            button.disabled = true;
            button.textContent = 'Generating...';

            try {
                const response = await fetch(aiForm.action, { method: 'POST', body: formData });
                const data = await response.json();

                resultBox.innerHTML = `
                    <div class="ai-list">
                        <div class="ai-item"><strong>Academic Remarks</strong><p>${data.remarks}</p></div>
                        <div class="ai-item"><strong>Actionable Recommendations</strong><ul>${data.recommendations.map((item) => `<li>${item}</li>`).join('')}</ul></div>
                        <div class="ai-item"><strong>Personalized Study Plan</strong><ul>${data.study_plan.map((item) => `<li>${item}</li>`).join('')}</ul></div>
                    </div>
                `;
            } catch (error) {
                resultBox.innerHTML = '<div class="ai-item">Unable to generate insights right now.</div>';
            } finally {
                button.disabled = false;
                button.textContent = 'Generate AI Insight';
            }
        });
    }
});
