<!DOCTYPE html>
<html lang="en">
<head>
  <title>AI Chat</title>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: #f0f2f5;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .chat-wrapper {
      width: 100%;
      max-width: 700px;
      background: #ffffff;
      border-radius: 16px;
      border: 1px solid #e5e7eb;
      display: flex;
      flex-direction: column;
      height: 620px;
      overflow: hidden;
      box-shadow: 0 4px 24px rgba(0,0,0,0.07);
    }

    /* Header */
    .chat-header {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 14px 20px;
      border-bottom: 1px solid #f0f0f0;
      background: #ffffff;
    }

    .header-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: #f3f4f6;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .header-avatar i {
      font-size: 18px;
      color: #6b7280;
    }

    .header-info p {
      font-size: 14px;
      font-weight: 600;
      color: #111827;
      line-height: 1.2;
    }

    .header-info span {
      font-size: 12px;
      color: #6b7280;
      display: flex;
      align-items: center;
      gap: 4px;
      margin-top: 2px;
    }

    .online-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: #22c55e;
      display: inline-block;
    }

    .header-actions {
      margin-left: auto;
      display: flex;
      gap: 8px;
    }

    .header-actions button {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      border: none;
      background: transparent;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #6b7280;
      transition: background 0.15s;
    }

    .header-actions button:hover {
      background: #f3f4f6;
      color: #111827;
    }

    .header-actions button i {
      font-size: 18px;
    }

    /* Messages area */
    .chat-messages {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 16px;
      background: #fafafa;
    }

    .chat-messages::-webkit-scrollbar { width: 4px; }
    .chat-messages::-webkit-scrollbar-track { background: transparent; }
    .chat-messages::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 2px; }

    .msg {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      max-width: 80%;
    }

    .msg.user {
      align-self: flex-end;
      flex-direction: row-reverse;
    }

    .msg.bot {
      align-self: flex-start;
    }

    .bot-icon {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: #ffffff;
      border: 1px solid #e5e7eb;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .bot-icon i {
      font-size: 15px;
      color: #6b7280;
    }

    .msg-content {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .user .msg-content {
      align-items: flex-end;
    }

    .bubble {
      padding: 10px 14px;
      border-radius: 16px;
      font-size: 14px;
      line-height: 1.55;
      word-break: break-word;
    }

    .user .bubble {
      background: #111827;
      color: #ffffff;
      border-radius: 16px 4px 16px 16px;
    }

    .bot .bubble {
      background: #ffffff;
      color: #111827;
      border: 1px solid #e5e7eb;
      border-radius: 4px 16px 16px 16px;
    }

    .msg-time {
      font-size: 11px;
      color: #9ca3af;
      padding: 0 4px;
    }

    /* Typing indicator */
    .typing-bubble {
      display: flex;
      gap: 5px;
      align-items: center;
      padding: 12px 16px;
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 4px 16px 16px 16px;
    }

    .typing-bubble span {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #9ca3af;
      animation: pulse 1.2s infinite;
    }

    .typing-bubble span:nth-child(2) { animation-delay: 0.2s; }
    .typing-bubble span:nth-child(3) { animation-delay: 0.4s; }

    @keyframes pulse {
      0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); }
      40% { opacity: 1; transform: scale(1); }
    }

    /* Footer / Input */
    .chat-footer {
      padding: 14px 20px;
      border-top: 1px solid #f0f0f0;
      background: #ffffff;
    }

    .input-row {
      display: flex;
      align-items: center;
      gap: 8px;
      background: #f3f4f6;
      border: 1px solid #e5e7eb;
      border-radius: 50px;
      padding: 6px 6px 6px 16px;
      transition: border-color 0.15s;
    }

    .input-row:focus-within {
      border-color: #9ca3af;
      background: #ffffff;
    }

    .input-row input {
      flex: 1;
      background: transparent;
      border: none;
      outline: none;
      font-size: 14px;
      color: #111827;
      line-height: 1.5;
    }

    .input-row input::placeholder {
      color: #9ca3af;
    }

    .send-btn {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      border: none;
      background: #111827;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: opacity 0.15s, transform 0.1s;
    }

    .send-btn:hover { opacity: 0.8; }
    .send-btn:active { transform: scale(0.94); }

    .send-btn i {
      font-size: 16px;
      color: #ffffff;
    }

    .footer-note {
      font-size: 11px;
      color: #9ca3af;
      text-align: center;
      margin-top: 10px;
    }

    /* Markdown rendering inside bot bubble */
    .bot .bubble h1, .bot .bubble h2, .bot .bubble h3 {
      font-size: 15px;
      font-weight: 600;
      color: #111827;
      margin: 14px 0 6px;
    }
    .bot .bubble h1 { font-size: 16px; }
    .bot .bubble h2 { font-size: 15px; }
    .bot .bubble h3 { font-size: 14px; }
    .bot .bubble p { margin: 6px 0; line-height: 1.6; }
    .bot .bubble ul, .bot .bubble ol {
      padding-left: 18px;
      margin: 6px 0;
    }
    .bot .bubble li { margin: 4px 0; line-height: 1.55; }
    .bot .bubble strong { font-weight: 600; color: #111827; }
    .bot .bubble em { font-style: italic; }
    .bot .bubble code {
      background: #f3f4f6;
      border: 1px solid #e5e7eb;
      border-radius: 4px;
      padding: 1px 5px;
      font-family: 'Menlo', 'Consolas', monospace;
      font-size: 12.5px;
      color: #374151;
    }
    .bot .bubble pre {
      background: #1e1e2e;
      border-radius: 10px;
      padding: 14px 16px;
      margin: 10px 0;
      overflow-x: auto;
    }
    .bot .bubble pre code {
      background: transparent;
      border: none;
      padding: 0;
      font-size: 13px;
      color: #cdd6f4;
      line-height: 1.6;
    }
    .bot .bubble blockquote {
      border-left: 3px solid #e5e7eb;
      padding-left: 12px;
      color: #6b7280;
      margin: 8px 0;
      font-style: italic;
    }
    .bot .bubble hr {
      border: none;
      border-top: 1px solid #f0f0f0;
      margin: 10px 0;
    }
    .bot .bubble a { color: #2563eb; text-decoration: none; }
    .bot .bubble a:hover { text-decoration: underline; }
    .bot .bubble > *:first-child { margin-top: 0; }
    .bot .bubble > *:last-child { margin-bottom: 0; }
  </style>
</head>
<body>

<div class="chat-wrapper">

  <!-- Header -->
  <div class="chat-header">
    <div class="header-avatar">
      <i class="ti ti-sparkles"></i>
    </div>
    <div class="header-info">
      <p>AI Assistant</p>
      <span><span class="online-dot"></span>Online</span>
    </div>
    <div class="header-actions">
      <button title="Search" aria-label="Search">
        <i class="ti ti-search"></i>
      </button>
      <button title="More options" aria-label="More options">
        <i class="ti ti-dots"></i>
      </button>
    </div>
  </div>

  <!-- Messages -->
  <div class="chat-messages" id="chatBox"></div>

  <!-- Footer -->
  <div class="chat-footer">
    <div class="input-row">
      <input
        type="text"
        id="message"
        placeholder="Message AI Assistant…"
        autocomplete="off"
      />
      <button class="send-btn" onclick="sendMessage()" aria-label="Send message">
        <i class="ti ti-arrow-up"></i>
      </button>
    </div>
    <p class="footer-note">AI can make mistakes. Please verify important information.</p>
  </div>

</div>

<script>
  const chatBox = document.getElementById('chatBox');

  function getTime() {
    const d = new Date();
    let h = d.getHours(), m = d.getMinutes();
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    return h + ':' + String(m).padStart(2, '0') + ' ' + ampm;
  }

  marked.setOptions({ breaks: true, gfm: true });

  function appendMessage(message, type) {
    const time = getTime();
    const div = document.createElement('div');
    div.className = 'msg ' + type;

    const content = type === 'bot'
      ? marked.parse(message)
      : message.replace(/</g, '&lt;').replace(/>/g, '&gt;');

    if (type === 'bot') {
      div.innerHTML = `
        <div class="bot-icon"><i class="ti ti-sparkles"></i></div>
        <div class="msg-content">
          <div class="bubble">${content}</div>
          <span class="msg-time">${time}</span>
        </div>
      `;
    } else {
      div.innerHTML = `
        <div class="msg-content">
          <div class="bubble">${content}</div>
          <span class="msg-time">${time}</span>
        </div>
      `;
    }

    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  function showTyping() {
    const div = document.createElement('div');
    div.className = 'msg bot';
    div.id = 'typing';
    div.innerHTML = `
      <div class="bot-icon"><i class="ti ti-sparkles"></i></div>
      <div class="msg-content">
        <div class="typing-bubble">
          <span></span><span></span><span></span>
        </div>
      </div>
    `;
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  async function loadHistory() {
    try {
      const response = await fetch('/api/history', {
        headers: { 'Accept': 'application/json' }
      });
      const chats = await response.json();
      chatBox.innerHTML = '';
      chats.reverse().forEach(chat => {
        appendMessage(chat.question, 'user');
        appendMessage(chat.answer, 'bot');
      });
    } catch (error) {
      console.error('History Error:', error);
    }
  }

  async function sendMessage() {
    const input = document.getElementById('message');
    const message = input.value.trim();
    if (!message) return;

    appendMessage(message, 'user');
    input.value = '';
    showTyping();

    try {
      const response = await fetch('/api/chat', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify({ message })
      });

      const data = await response.json();
      document.getElementById('typing')?.remove();
      appendMessage(data.answer || 'No response received.', 'bot');

    } catch (error) {
      document.getElementById('typing')?.remove();
      appendMessage('Something went wrong. Please try again.', 'bot');
      console.error('Chat Error:', error);
    }
  }

  document.getElementById('message').addEventListener('keypress', function (e) {
    if (e.key === 'Enter') sendMessage();
  });

  loadHistory();
</script>

</body>
</html>