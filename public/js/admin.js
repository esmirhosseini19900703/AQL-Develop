document.getElementById('chat-form').addEventListener('submit', function(event) {
  event.preventDefault();
  const input = document.getElementById('chat-input');
  const message = input.value.trim();
  if (message) {
    addMessage('user', message);
    input.value = '';
    // Simulate a bot response for demonstration purposes
    setTimeout(() => {
      addMessage('bot', 'This is a simulated response.');
    }, 1000);
  }
});

function addMessage(sender, text) {
  const messagesContainer = document.getElementById('chat-messages');
  const messageElement = document.createElement('div');
  messageElement.classList.add('chat-message');
  if (sender === 'user') {
    messageElement.classList.add('user');
  }
  messageElement.textContent = text;
  messagesContainer.appendChild(messageElement);
  messagesContainer.scrollTop = messagesContainer.scrollHeight;
}
