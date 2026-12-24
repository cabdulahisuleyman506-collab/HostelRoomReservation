(() => {
  'use strict';
  const $ = s => document.querySelector(s);
  const all = s => [...document.querySelectorAll(s)];
  const initial = window.HOSTEL_ROOMS || [];
  const sampleRequests = [
    {id:'HV-1042', guest:'Alex Morgan', room:'Private Double', stay:'12–15 May', guests:2, created:'2 May', status:'Pending'},
    {id:'HV-1043', guest:'Sam Taylor', room:'Social Dorm', stay:'18–20 May', guests:3, created:'4 May', status:'Pending'},
    {id:'HV-1044', guest:'Jamie Lee', room:'Solo Single', stay:'21–23 May', guests:1, created:'6 May', status:'Approved'}
  ];
  const read = (key, fallback) => {
    try { return JSON.parse(sessionStorage.getItem(key)) ?? fallback; } catch { return fallback; }
  };
  const save = (key, value) => { try { sessionStorage.setItem(key, JSON.stringify(value)); } catch {} };
  const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const params = new URLSearchParams(location.search);
  const menu = $('.menu-toggle');
  menu?.addEventListener('click', () => {
    const open = $('.main-nav').classList.toggle('open');
    menu.setAttribute('aria-expanded', String(open));
    menu.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
  });
  const filterRooms = () => {
    const type = $('#type-filter')?.value || '';
    const guests = Number($('#guest-filter')?.value || 0);
    let count = 0;
    all('#room-grid .room-card').forEach(card => {
      const visible = (!type || card.dataset.type === type) && Number(card.dataset.capacity) >= guests;
      card.hidden = !visible;
      if (visible) count++;
    });
    if ($('#result-count')) $('#result-count').textContent = count + (count === 1 ? ' room' : ' rooms');
    if ($('#no-rooms')) $('#no-rooms').hidden = count !== 0;
  };
  $('#type-filter')?.addEventListener('change', filterRooms);
  $('#guest-filter')?.addEventListener('change', filterRooms);
  $('#reset-filter')?.addEventListener('click', () => {
    $('#type-filter').value = ''; $('#guest-filter').value = '0'; filterRooms();
  });
  const booking = $('#booking-form');
  if (booking) {
    const select = $('#room-select');
    select.innerHTML = initial.map(r => '<option value="'+esc(r.id)+'">'+esc(r.name)+'</option>').join('');
    select.value = initial.some(r => r.id === params.get('room')) ? params.get('room') : initial[0].id;
    const today = new Date();
    const localDate = d => [d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-');
    const tomorrow = new Date(today); tomorrow.setDate(today.getDate()+1);
    const checkin = booking.elements.checkin, checkout = booking.elements.checkout;
    checkin.min = localDate(today); checkout.min = localDate(tomorrow);
    const update = () => {
      const r = initial.find(x => x.id === select.value);
      $('#summary-image').src = 'assets/images/'+r.image+'.webp';
      $('#summary-image').alt = r.name+' interior';
      $('#summary-name').textContent = r.name;
      $('#summary-price').textContent = '€'+r.price+' / night';
      booking.elements.guests.max = r.capacity;
      $('#booking-back').href = 'room-'+r.id+'.html';
    };
    select.addEventListener('change', update); update();
    checkin.addEventListener('change', () => {
      if (!checkin.value) return;
      const d = new Date(checkin.value+'T12:00:00'); d.setDate(d.getDate()+1);
      checkout.min = localDate(d);
    });
    booking.addEventListener('submit', e => {
      e.preventDefault();
      const error = $('#booking-error');
      const r = initial.find(x => x.id === select.value);
      if (!checkin.value || checkout.value <= checkin.value || Number(booking.elements.guests.value) > r.capacity) {
        error.textContent = 'Choose a later check-out date and a guest count within room capacity.';
        error.hidden = false; return;
      }
      location.href = 'confirmation.html?ref=HV-'+Math.random().toString(36).slice(2,8).toUpperCase();
    });
  }
  if ($('#reference')) {
    const ref = params.get('ref');
    $('#reference').textContent = /^HV-[A-Z0-9]{6}$/.test(ref || '') ? 'Preview reference: '+ref : 'Preview reference';
  }
  $('#login-form')?.addEventListener('submit', e => { e.preventDefault(); location.href = 'admin-dashboard.html'; });
  let rooms = read('hostel-demo-rooms', initial.map(r => ({...r,active:true})));
  let requests = read('hostel-demo-requests', sampleRequests);
  const roomRows = $('#admin-room-rows');
  const drawRooms = () => {
    if (!roomRows) return;
    roomRows.innerHTML = rooms.map(r => '<tr><td>'+esc(r.name)+'</td><td>'+esc(r.capacity)+'</td><td>€'+esc(r.price)+'</td><td><span class="badge">'+(r.active?'Active':'Inactive')+'</span></td><td><a href="admin-room-edit.html?id='+encodeURIComponent(r.id)+'">Edit</a></td></tr>').join('') || '<tr><td colspan="5">No rooms found.</td></tr>';
  };
  drawRooms();
  const edit = $('#room-edit-form');
  if (edit) {
    const existing = rooms.find(r => r.id === params.get('id'));
    if (existing) {
      for (const k of ['name','capacity','price','type','desc']) edit.elements[k].value = existing[k];
      edit.elements.active.checked = existing.active;
      const del = $('#delete-room');
      del.hidden = false;
      const linked = requests.some(r => r.room === existing.name);
      if (linked) { del.disabled = true; del.title = 'Rooms with reservation history must be deactivated.'; }
      del.addEventListener('click', () => {
        if (!linked && confirm('Delete this demo room?')) {
          rooms = rooms.filter(r => r.id !== existing.id);
          save('hostel-demo-rooms', rooms); location.href = 'admin-rooms.html';
        }
      });
    }
    edit.addEventListener('submit', e => {
      e.preventDefault();
      const data = new FormData(edit);
      const r = {id:existing?.id || 'demo-'+Date.now(), name:data.get('name'), capacity:Number(data.get('capacity')), price:Number(data.get('price')), type:data.get('type'), desc:data.get('desc'), active:data.has('active')};
      rooms = existing ? rooms.map(x => x.id === existing.id ? r : x) : [...rooms,r];
      save('hostel-demo-rooms', rooms); location.href = 'admin-rooms.html';
    });
  }
  const requestRows = $('#request-rows');
  const badge = s => '<span class="badge '+esc(s.toLowerCase())+'">'+esc(s)+'</span>';
  const drawRequests = () => {
    if (!requestRows) return;
    const status = $('#status-filter').value;
    const search = $('#request-search').value.toLowerCase();
    const filtered = requests.filter(r => (!status || r.status === status) && (r.id+' '+r.guest).toLowerCase().includes(search));
    requestRows.innerHTML = filtered.map(r => '<tr><td>'+esc(r.id)+'</td><td>'+esc(r.guest)+'</td><td>'+esc(r.room)+'</td><td>'+esc(r.stay)+'</td><td>'+badge(r.status)+'</td><td><a href="admin-request-detail.html?id='+encodeURIComponent(r.id)+'">Review</a></td></tr>').join('') || '<tr><td colspan="6">No requests match.</td></tr>';
  };
  drawRequests();
  $('#status-filter')?.addEventListener('change', drawRequests);
  $('#request-search')?.addEventListener('input', drawRequests);
  const detail = $('#request-detail');
  if (detail) {
    const r = requests.find(x => x.id === params.get('id'));
    if (!r) { detail.textContent = 'Request not found.'; return; }
    detail.innerHTML = '<h2>'+esc(r.id)+'</h2><p>Guest · '+esc(r.guest)+'</p><p>Room · '+esc(r.room)+'</p><p>Stay · '+esc(r.stay)+'</p><p>Guests · '+esc(r.guests)+'</p><p>Created · '+esc(r.created)+'</p><p>Status · '+badge(r.status)+'</p><form id="status-form"><label>New status<select name="status"><option>Approved</option><option>Rejected</option><option>Cancelled</option></select></label><button class="btn primary">Update status</button> <a class="btn outline" href="admin-requests.html">Back</a></form><p class="muted">Preview changes only. No database is updated.</p>';
    $('#status-form').addEventListener('submit', e => {
      e.preventDefault(); r.status = e.target.elements.status.value;
      save('hostel-demo-requests', requests); location.href = 'admin-requests.html';
    });
  }
  if ($('.stat-grid')) {
    const stats = all('.stat strong');
    if (stats.length === 3) {
      stats[0].textContent = rooms.filter(r => r.active).length;
      stats[1].textContent = requests.filter(r => r.status === 'Pending').length;
      stats[2].textContent = requests.filter(r => r.status === 'Approved').length;
    }
  }
})();
