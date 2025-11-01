

document.addEventListener('click', function (e) {
  const t = e.target;
  if (t.matches('.connect-btn')) {
    const capsuleId = t.getAttribute('data-capsule-id');
    console.log('capsuleId:', capsuleId);

    if (!capsuleId) return alert('Missing capsule id');
    t.disabled = true;
    t.innerText = 'Connecting...';

    const fd = new FormData();
    fd.append('capsule_id', capsuleId);

    fetch('../queries/start-chat.php', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    }).then(r => r.json()).then(resp => {
      if (!resp || !resp.success) {
        alert('Error: ' + (resp && resp.error ? resp.error : 'Unknown'));
        t.disabled = false;
        t.innerText = 'Connect';
        return;
      }
     
      const url = '../pages/chat.php?room=' + encodeURIComponent(resp.room_id) +
                  '&token=' + encodeURIComponent(resp.token) +
                  '&uid=' + encodeURIComponent(resp.user_id);
      window.location.href = url;
    }).catch(err => {
      console.error(err);
      alert('Network error');
      t.disabled = false;
      t.innerText = 'Connect';
    });
  }
});
