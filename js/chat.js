(function () {
  if (!window.__CHAT_INIT) {
    console.error('Chat init data missing.');
    return;
  }
  const init = window.__CHAT_INIT;
  
  document.addEventListener('DOMContentLoaded', () => {
    const init = window.__CHAT_INIT;
    const chatInfo = document.getElementById('chat-info');
    if (chatInfo) {
      chatInfo.innerHTML = `
        <img src="../Assets/profile-pics/${init.other_pic}" 
             alt="${init.other_username} profile"
             style="width:40px;height:40px;border-radius:50%;object-fit:cover;margin-right:8px;">
        <span style="font-weight:bold;">${init.other_username}</span>
      `;
    }
  });

  const ROOM = init.room_id;
  const USER = init.user_id;
  const TOKEN = init.token;
  const SOCKET_URL = init.socket_url;

  const messagesEl = document.getElementById('messages');
  const form = document.getElementById('chat-form');
  const input = document.getElementById('message-input');

  // Connect
  const socket = io(SOCKET_URL, {
    auth: { token: TOKEN, user_id: USER, room_id: ROOM },
    transports: ['websocket', 'polling']
  });

  socket.on('connect', () => {
    console.log('Socket connected', socket.id);
  });

  socket.on('connect_error', (err) => {
    console.error('Socket connect error:', err.message || err);
    const p = document.createElement('div');
    p.innerText = 'Connection error: ' + (err.message || err);
    p.style.color = 'red';
    messagesEl.appendChild(p);
  });
  
  socket.on('history', (payload) => {
    if (!payload || !Array.isArray(payload.messages)) return;
    messagesEl.innerHTML = '';
   
    const arr = payload.messages.slice().reverse();
    arr.forEach(renderMessage);
    scrollToBottom();
  });

  socket.on('new_message', (msg) => {
    renderMessage(msg);
    scrollToBottom();
  });
  
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const txt = input.value.trim();
    if (!txt) return;
    socket.emit('message', { room_id: ROOM, content: txt });
    input.value = '';
  });

  function renderMessage(m) {
    const div = document.createElement('div');
    div.style.marginBottom = '40px';
    const me = (m.sender_id == USER);
    
    // Create message container 
    const messageContainer = document.createElement('div');
    messageContainer.style.display = 'flex';
    messageContainer.style.flexDirection = 'column';
    messageContainer.style.alignItems = me ? 'flex-end' : 'flex-start';
    
    // Create message bubble
    const bubble = document.createElement('div');
    bubble.style.padding = '12px 18px';
    bubble.style.borderRadius = me ? '18px 18px 5px 18px' : '18px 18px 18px 5px';
    bubble.style.maxWidth = '100%';
    bubble.style.wordBreak = 'break-word';
    bubble.style.background = me ? 'rgba(240, 240, 245, 0.95)' : 'linear-gradient(135deg, rgba(172, 107, 252, 0.8), rgba(91, 63, 249, 0.8))';
    bubble.style.color = me ? '#333' : 'white';
    bubble.style.boxShadow = me ? '0 4px 10px rgba(0, 0, 0, 0.1)' : '0 4px 10px rgba(0, 0, 0, 0.15)';
    bubble.innerText = m.content;
    
    // Create metadata
    const meta = document.createElement('div');
    meta.style.fontSize = '11px';
    meta.style.color = 'rgba(255, 255, 255, 0.7)';
    meta.style.marginTop = '4px';
    meta.style.padding = '0 8px';
    meta.innerText = (m.sender_name ? m.sender_name + ' • ' : '') + (new Date(m.created_at).toLocaleString());
    
    // Append elements
    messageContainer.appendChild(bubble);
    messageContainer.appendChild(meta);
    div.appendChild(messageContainer);
    messagesEl.appendChild(div);
  }

  function scrollToBottom() {
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }
})();

document.addEventListener('DOMContentLoaded', function() {
  const toggleBtn = document.getElementById('toggle-conversations');
  const conversationsCol = document.getElementById('conversations-col');
  
  if (toggleBtn && conversationsCol) {
    toggleBtn.addEventListener('click', function() {
      conversationsCol.classList.toggle('show');
    });
  }
});