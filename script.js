// script.js - complete client logic (geolocation, send/save, one-tap SOS)
// Make sure this file is saved as C:\xampp\htdocs\women_safety_app\script.js

document.addEventListener('DOMContentLoaded', () => {
  const sendBtn = document.getElementById('sendBtn');
  const saveBtn = document.getElementById('saveBtn');
  const sosBtn = document.getElementById('sosBtn');
  const statusEl = document.getElementById('status');
  const nameEl = document.getElementById('name');
  const phoneEl = document.getElementById('phone');
  const locationEl = document.getElementById('location');
  const messageEl = document.getElementById('message');

  /* ---------- helper functions ---------- */
  function showStatus(text, isError = false) {
    if (!statusEl) return;
    statusEl.textContent = text;
    statusEl.style.color = isError ? '#c62828' : '#7B2CBF';
  }

  function getFormData() {
    return {
      name: nameEl ? nameEl.value.trim() : '',
      phone: phoneEl ? phoneEl.value.trim() : '',
      location: locationEl ? locationEl.value.trim() : '',
      message: messageEl ? messageEl.value.trim() : ''
    };
  }

  async function postJson(url, data) {
    const res = await fetch(url, {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(data)
    });
    // try parse JSON; if parse fails, throw
    const text = await res.text();
    try { return JSON.parse(text); }
    catch(e) { throw new Error('Invalid JSON response: ' + text); }
  }

  /* ---------- geolocation auto-fill (on load) ---------- */
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition((pos) => {
      const lat = pos.coords.latitude.toFixed(6);
      const lon = pos.coords.longitude.toFixed(6);
      const mapsUrl = `https://maps.google.com/?q=${lat},${lon}`;
      // only set if location is empty
      if (locationEl && !locationEl.value.trim()) locationEl.value = mapsUrl;
    }, (err) => {
      // silently ignore if user denies or fails
      console.log('Geolocation not enabled or failed:', err && err.message);
    }, {timeout:7000});
  }

  /* ---------- attach location to message ---------- */
  function attachLocationToMessage(data) {
    let msg = data.message || '';
    if (data.location) {
      if (!/location:/i.test(msg)) {
        msg = `${msg} Location: ${data.location}`.trim();
      }
    }
    return msg;
  }

  /* ---------- Send SMS handler ---------- */
  if (sendBtn) {
    sendBtn.addEventListener('click', async () => {
      const data = getFormData();
      if (!data.name || !data.phone) { showStatus('Please fill required fields.', true); return; }
      showStatus('Sending SMS...');
      data.message = attachLocationToMessage(data);
      try {
        const res = await postJson('send_alert.php', data);
        if (res.success) {
          showStatus(res.simulated ? 'SMS simulated & saved.' : 'SMS sent successfully!');
        } else {
          showStatus('Failed to send SMS: ' + (res.error || 'Unknown'), true);
        }
      } catch (err) {
        showStatus('Request failed: ' + err.message, true);
      }
    });
  }

  /* ---------- Save Request handler ---------- */
  if (saveBtn) {
    saveBtn.addEventListener('click', async () => {
      const data = getFormData();
      if (!data.name || !data.phone) { showStatus('Please fill required fields.', true); return; }
      showStatus('Saving request...');
      data.message = attachLocationToMessage(data);
      try {
        const res = await postJson('save_request.php', data);
        if (res.success) {
          showStatus('Request saved!');
        } else {
          showStatus('Save failed: ' + (res.error || 'Unknown'), true);
        }
      } catch (err) {
        showStatus('Request failed: ' + err.message, true);
      }
    });
  }

  /* ---------- One-Tap SOS handler ---------- */
  if (sosBtn) {
    sosBtn.addEventListener('click', async () => {
      if (!confirm('Send SOS now? This will send an SMS to the recipient.')) return;

      // get or prompt name/phone
      const name = (nameEl && nameEl.value.trim()) || prompt('Your name (for alert):', 'Unknown');
      const phone = (phoneEl && phoneEl.value.trim()) || prompt('Recipient phone (with country code):', '+91');
      if (!phone) { alert('Recipient phone required.'); return; }

      // determine location (prefer the location input; fallback to GPS)
      let loc = (locationEl && locationEl.value.trim()) || '';
      if (!loc && navigator.geolocation) {
        try {
          const pos = await new Promise((res, rej) => {
            navigator.geolocation.getCurrentPosition(res, rej, {timeout:7000});
          });
          const lat = pos.coords.latitude.toFixed(6);
          const lon = pos.coords.longitude.toFixed(6);
          loc = `https://maps.google.com/?q=${lat},${lon}`;
          if (locationEl) locationEl.value = loc;
        } catch (e) {
          // ignore geolocation error
        }
      }

      // message content
      let msg = (messageEl && messageEl.value.trim()) || 'I need help.';
      if (loc && !/location:/i.test(msg)) msg = `${msg} Location: ${loc}`;

      // POST to send_alert.php
      showStatus('Sending SOS...');
      try {
        const res = await postJson('send_alert.php', { name, phone, location: loc, message: msg });
        if (res.success) {
          if (res.simulated) {
            alert('SOS sent (simulated & saved).');
            showStatus('SMS simulated & saved.');
          } else {
            alert('SOS sent successfully!');
            showStatus('SMS sent successfully!');
          }
        } else {
          alert('Send failed: ' + (res.error || 'Unknown'));
          showStatus('Send failed: ' + (res.error || 'Unknown'), true);
        }
      } catch (err) {
        alert('Request failed: ' + err.message);
        showStatus('Request failed: ' + err.message, true);
      }
    });
  }

  // small UX: clear status after a while
  setInterval(() => {
    if (statusEl && statusEl.textContent && statusEl.textContent.length > 0) {
      statusEl.textContent = statusEl.textContent; // keep it stable; remove if you want auto-clear
    }
  }, 60000);
});
