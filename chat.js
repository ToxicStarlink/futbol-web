// Enviar mensajes
document.getElementById('send-btn').addEventListener('click', () => {
    const messageInput = document.getElementById('message-input');
    const message = messageInput.value.trim();
    if (message) {
        const messages = document.getElementById('messages');
        const newMessage = document.createElement('div');
        newMessage.classList.add('message', 'sent');
        newMessage.textContent = message;
        messages.appendChild(newMessage);
        messageInput.value = '';
        messages.scrollTop = messages.scrollHeight;
    }
});

// Abrir nueva pestaña al presionar el botón de llamada
document.getElementById('call-btn').addEventListener('click', () => {
    window.open('call.html', '_blank');
});