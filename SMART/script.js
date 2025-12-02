// script.js - SmartApartment (works with the provided PHP endpoints)

// App state
let currentUser = null;

// Demo login (use demo accounts: admin@gmail.com, manager@gmail.com, tenant@gmail.com; password 1234)
function handleLogin(e) {
  e.preventDefault();
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value.trim();
  const role = document.getElementById('role').value;
  const demo = { admin: 'admin@gmail.com', manager: 'manager@gmail.com', tenant: 'tenant@gmail.com' };

  if (demo[role] === email && password === '1234') {
    currentUser = { email, role, name: email.split('@')[0] };
    document.getElementById('login-page').classList.add('hidden');
    document.getElementById('navbar').classList.remove('hidden');
    document.getElementById('user-info').textContent = `${currentUser.name} (${currentUser.role})`;
    showPage('homepage');
    loadDashboard();
  } else {
    alert('Invalid credentials (demo).');
  }
}

function logout() {
  currentUser = null;
  document.getElementById('navbar').classList.add('hidden');
  hideAllPages();
  document.getElementById('login-page').classList.remove('hidden');
}

function showPage(id) {
  hideAllPages();
  const el = document.getElementById(id);
  if (el) el.classList.remove('hidden');
  if (id === 'tenants-page') loadTenants();
  if (id === 'maintenance-page') loadMaintenanceRequests();
  if (id === 'announcements-page') loadAnnouncements();
  if (id === 'payments-page') loadPayments();
  if (id === 'utilities-page') loadUtilities();
}

function hideAllPages() {
  const pages = ['homepage','tenants-page','manager-page','maintenance-page','announcements-page','payments-page','utilities-page','login-page'];
  pages.forEach(p => {
    const el = document.getElementById(p);
    if (el) el.classList.add('hidden');
  });
}

function returnToDashboard() {
  hideAllPages();
  document.getElementById('homepage').classList.remove('hidden');
}

// Dashboard quick load
function loadDashboard() {
  // set simple placeholders and load open maintenance count
  fetch('getMaintenance.php')
    .then(r => r.json())
    .then(j => {
      if (j.success) {
        const open = j.data.filter(x => x.status === 'pending' || x.status === 'in-progress').length;
        const el = document.getElementById('dashboard-open-requests');
        if (el) el.textContent = open;
      }
    }).catch(console.error);
}

// TENANTS
async function loadTenants() {
  const container = document.getElementById('tenants-grid');
  if (!container) return;
  container.innerHTML = '<div class="p-6">Loading...</div>';
  try {
    const res = await fetch('getTenants.php');
    const json = await res.json();
    if (!json.success) throw new Error(json.error || 'Failed');
    const tenants = json.data;
    if (!tenants.length) container.innerHTML = '<div class="p-6">No tenants</div>';
    else {
      container.innerHTML = tenants.map(t => `
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
          <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
              <span class="text-blue-600 font-bold">${(t.name||'U').charAt(0)}</span>
            </div>
            <div>
              <h3 class="font-bold text-gray-900">${t.name}</h3>
              <p class="text-gray-600 text-sm">${t.email || ''}</p>
            </div>
          </div>
          <div class="space-y-2">
            <div class="flex justify-between"><span class="text-gray-600">Unit:</span><span class="font-semibold">${t.unit}</span></div>
            <div class="flex justify-between"><span class="text-gray-600">Rent:</span><span class="font-semibold">$${parseFloat(t.rent||0).toFixed(2)}</span></div>
            <div class="flex justify-between"><span class="text-gray-600">Status:</span><span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">${t.status||''}</span></div>
          </div>
        </div>
      `).join('');
    }
  } catch (err) {
    console.error(err);
    container.innerHTML = '<div class="p-6 text-red-500">Error loading tenants</div>';
  }
}

async function addTenant(event) {
  event.preventDefault();
  const name = document.getElementById('tenant-name').value.trim();
  const email = document.getElementById('tenant-email').value.trim();
  const unit = document.getElementById('tenant-unit').value.trim();
  const rent = document.getElementById('tenant-rent').value.trim();

  if (!name || !unit) { alert('Name and Unit required'); return; }

  const fd = new FormData();
  fd.append('name', name);
  fd.append('email', email);
  fd.append('unit', unit);
  fd.append('rent', rent || 0);

  try {
    const res = await fetch('addTenant.php', { method:'POST', body: fd });
    const j = await res.json();
    if (j.success) { closeModal('add-tenant-modal'); document.querySelector('#add-tenant-modal form')?.reset(); loadTenants(); }
    else alert(j.error || 'Failed to add');
  } catch (e) { console.error(e); alert('Error'); }
}

// MAINTENANCE
async function loadMaintenanceRequests() {
  const container = document.getElementById('maintenance-list');
  if (!container) return;
  container.innerHTML = '<div class="p-6">Loading...</div>';
  try {
    const res = await fetch('getMaintenance.php');
    const j = await res.json();
    if (!j.success) throw new Error(j.error || 'Failed');
    const arr = j.data;
    if (!arr.length) container.innerHTML = '<div class="p-6">No requests</div>';
    else {
      const statusColors = { pending:'bg-yellow-100 text-yellow-800', 'in-progress':'bg-blue-100 text-blue-800', completed:'bg-green-100 text-green-800' };
      const priorityColors = { low:'bg-gray-100', medium:'bg-yellow-100', high:'bg-orange-100', urgent:'bg-red-100' };
      container.innerHTML = arr.map(r => `
        <div class="bg-white rounded-xl shadow-lg p-6 maintenance-item" data-status="${r.status}">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-lg font-bold text-gray-900">${(r.type||'Issue')}</h3>
              <p class="text-gray-600">${r.tenant} - Unit ${r.unit || ''}</p>
            </div>
            <div class="flex space-x-2">
              <span class="px-3 py-1 rounded-full text-xs ${priorityColors[r.priority]||''}">${r.priority || ''}</span>
              <span class="px-3 py-1 rounded-full text-xs ${statusColors[r.status]||''}">${r.status}</span>
            </div>
          </div>
          <p class="text-gray-700 mb-4">${r.description||''}</p>
          <div class="flex justify-between items-center">
            <span class="text-gray-500 text-sm">Submitted: ${r.date||''}</span>
            ${ (currentUser && currentUser.role !== 'tenant') ? `
              <div class="space-x-2">
                ${ r.status === 'pending' ? `<button onclick="updateMaintenance(${r.id}, 'in-progress')" class="bg-blue-primary text-white px-4 py-2 rounded-lg">Start</button>` : '' }
                ${ r.status === 'in-progress' ? `<button onclick="updateMaintenance(${r.id}, 'completed')" class="bg-green-500 text-white px-4 py-2 rounded-lg">Complete</button>` : '' }
              </div>
            ` : '' }
          </div>
        </div>
      `).join('');
    }
  } catch (e) { console.error(e); container.innerHTML = '<div class="p-6 text-red-500">Error loading maintenance</div>'; }
}

async function submitMaintenanceRequest(e) {
  e.preventDefault();
  const type = document.getElementById('maintenance-type').value;
  const priority = document.getElementById('maintenance-priority').value;
  const description = document.getElementById('maintenance-description').value.trim();

  if (!type || !description) { alert('Fill required'); return; }

  const fd = new FormData();
  fd.append('tenant', currentUser ? currentUser.name : 'Guest');
  fd.append('unit', 'A101');
  fd.append('type', type);
  fd.append('priority', priority);
  fd.append('description', description);

  try {
    const res = await fetch('addMaintenance.php', { method:'POST', body: fd });
    const j = await res.json();
    if (j.success) { closeModal('maintenance-modal'); document.querySelector('#maintenance-modal form')?.reset(); loadMaintenanceRequests(); }
    else alert(j.error || 'Failed');
  } catch (err) {
    console.error(err); alert('Error');
  }
}

async function updateMaintenance(id, status) {
  const fd = new FormData();
  fd.append('id', id);
  fd.append('status', status);
  try {
    const res = await fetch('updateMaintenance.php', { method:'POST', body: fd });
    const j = await res.json();
    if (j.success) loadMaintenanceRequests();
    else alert(j.error || 'Failed');
  } catch (e) { console.error(e); alert('Error updating'); }
}

// ANNOUNCEMENTS
async function loadAnnouncements() {
  const container = document.getElementById('announcements-list');
  if (!container) return;
  container.innerHTML = '<div class="p-6">Loading...</div>';
  try {
    const res = await fetch('getAnnouncement.php');
    const j = await res.json();
    if (!j.success) throw new Error(j.error || 'Failed');
    const arr = j.data;
    if (!arr.length) container.innerHTML = '<div class="p-6">No announcements</div>';
    else {
      container.innerHTML = arr.map(a => `
        <div class="bg-white rounded-xl shadow-lg p-6">
          <h3 class="text-xl font-bold">${a.title}</h3>
          <div class="flex items-center space-x-3 mb-2">
            <span class="px-3 py-1 rounded-full text-xs">${a.category}</span>
            <span class="text-gray-500 text-sm">By ${a.author}</span>
            <span class="text-gray-500 text-sm">${a.date}</span>
          </div>
          <p class="text-gray-700">${a.message}</p>
        </div>
      `).join('');
    }
  } catch (e) { console.error(e); container.innerHTML = '<div class="p-6 text-red-500">Error loading announcements</div>'; }
}

async function postAnnouncement(e) {
  e.preventDefault();
  const title = document.getElementById('announcement-title').value.trim();
  const category = document.getElementById('announcement-category').value;
  const message = document.getElementById('announcement-message').value.trim();
  if (!title || !message) { alert('Fill required'); return; }

  const fd = new FormData();
  fd.append('title', title);
  fd.append('category', category);
  fd.append('message', message);
  fd.append('author', currentUser ? currentUser.name : 'Management');

  try {
    const res = await fetch('addAnnouncement.php', { method:'POST', body: fd });
    const j = await res.json();
    if (j.success) { closeModal('announcement-modal'); document.querySelector('#announcement-modal form')?.reset(); loadAnnouncements(); }
    else alert(j.error || 'Failed');
  } catch (err) { console.error(err); alert('Error'); }
}

// PAYMENTS
async function loadPayments() {
  const history = document.getElementById('payment-history');
  if (!history) return;
  history.innerHTML = '<tr><td colspan="5" class="p-6">Loading...</td></tr>';
  try {
    const res = await fetch('getPayment.php');
    const j = await res.json();
    if (!j.success) throw new Error(j.error || 'Failed');
    const arr = j.data;
    if (!arr.length) history.innerHTML = '<tr><td colspan="5" class="p-6">No payments</td></tr>';
    else {
      history.innerHTML = arr.map(p => `
        <tr class="border-b border-gray-100">
          <td class="py-3 px-4">${p.date}</td>
          <td class="py-3 px-4">${p.type}</td>
          <td class="py-3 px-4">$${parseFloat(p.amount).toFixed(2)}</td>
          <td class="py-3 px-4">${p.status}</td>
          <td class="py-3 px-4">${p.method}</td>
        </tr>
      `).join('');
    }
  } catch (e) { console.error(e); history.innerHTML = '<tr><td colspan="5" class="p-6 text-red-500">Error loading payments</td></tr>'; }
}

async function processPayment(e) {
  e.preventDefault();
  const type = document.getElementById('payment-type').value;
  const amount = document.getElementById('payment-amount').value;
  const method = document.getElementById('payment-method').value;
  const notes = document.getElementById('payment-notes').value;

  if (!type || !amount) { alert('Fill required'); return; }
  const fd = new FormData();
  fd.append('type', type);
  fd.append('amount', amount);
  fd.append('method', method);
  fd.append('notes', notes);

  try {
    const res = await fetch('addPayment.php', { method:'POST', body: fd });
    const j = await res.json();
    if (j.success) { closeModal('payment-modal'); document.querySelector('#payment-modal form')?.reset(); loadPayments(); }
    else alert(j.error || 'Failed');
  } catch (e) { console.error(e); alert('Error'); }
}

// UTILITIES (local)
function loadUtilities() {
  const table = document.getElementById('utility-history');
  if (!table) return;
  table.innerHTML = utilityHistory.map(r => `
    <tr class="border-b border-gray-100">
      <td class="py-3 px-4 font-semibold">${r.month}</td>
      <td class="py-3 px-4">$${r.electricity}</td>
      <td class="py-3 px-4">$${r.water}</td>
      <td class="py-3 px-4">$${r.gas}</td>
      <td class="py-3 px-4">$${r.internet}</td>
      <td class="py-3 px-4 font-bold">$${r.total}</td>
    </tr>
  `).join('');
}

// MODALS
function closeModal(id) { const el = document.getElementById(id); if (el) el.classList.add('hidden'); }
window.addEventListener('click', (ev) => {
  ['add-tenant-modal','maintenance-modal','announcement-modal','payment-modal'].forEach(id => {
    const el = document.getElementById(id);
    if (el && ev.target === el) el.classList.add('hidden');
  });
});

// Wire up forms on DOM ready
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('login-form')?.addEventListener('submit', handleLogin);
  document.querySelector('#add-tenant-modal form')?.addEventListener('submit', addTenant);
  document.querySelector('#maintenance-modal form')?.addEventListener('submit', submitMaintenanceRequest);
  document.querySelector('#announcement-modal form')?.addEventListener('submit', postAnnouncement);
  document.querySelector('#payment-modal form')?.addEventListener('submit', processPayment);
});
