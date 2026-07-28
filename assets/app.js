/**
 * Wires a <form> up to a PHP endpoint using fetch(), and shows the
 * JSON {success, message} response in the page instead of reloading it.
 */
function handleFormSubmit(formId, endpoint, onSuccess) {
  const form = document.getElementById(formId);
  const messageBox = document.getElementById('form-message');
  const submitBtn = form.querySelector('button[type="submit"]');
  const originalLabel = submitBtn.textContent;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    messageBox.textContent = '';
    messageBox.className = 'form-message';
    submitBtn.disabled = true;
    submitBtn.textContent = 'Please wait…';

    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        body: new FormData(form),
      });
      const data = await response.json();

      messageBox.textContent = data.message;
      messageBox.classList.add(data.success ? 'success' : 'error');

      if (data.success && typeof onSuccess === 'function') {
        onSuccess(data);
      }
    } catch (err) {
      messageBox.textContent = 'Something went wrong. Please try again.';
      messageBox.classList.add('error');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = originalLabel;
    }
  });
}
