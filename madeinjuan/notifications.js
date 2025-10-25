// Lightweight notifications dropdown
(function(){
  function getNotifications(){
    return JSON.parse(localStorage.getItem('notifications') || '[]');
  }
  function saveNotifications(list){
    localStorage.setItem('notifications', JSON.stringify(list));
  }
  function getUnreadCount(){
    return getNotifications().filter(n => !n.read).length;
  }
  function renderDropdown(container){
    // remove existing dropdown if present
    const existing = container.querySelector('.notif-dropdown');
    if (existing) existing.remove();

    const list = getNotifications();
    const dropdown = document.createElement('div');
    dropdown.className = 'notif-dropdown absolute right-0 mt-2 w-80 bg-white border rounded shadow-lg z-50';
    dropdown.style.maxHeight = '320px';
    dropdown.style.overflow = 'auto';

    if (!list.length){
      dropdown.innerHTML = '<div class="p-4 text-sm text-gray-600">No notifications</div>';
    } else {
      let inner = '';
      list.slice().reverse().forEach(n => {
        inner += `<div class="p-3 border-b last:border-b-0 ${n.read ? 'bg-gray-50 text-gray-700' : 'bg-white text-black'}">
                    <div class="font-semibold text-sm">${escapeHtml(n.title)}</div>
                    <div class="text-xs text-gray-600">${escapeHtml(n.body)}</div>
                    <div class="text-2xs text-gray-400 mt-1">${new Date(n.date).toLocaleString()}</div>
                  </div>`;
      });
      dropdown.innerHTML = inner;
    }

    // Mark all as read when opening
    dropdown.addEventListener('click', function(e){
      const list = getNotifications();
      if (list.some(n => !n.read)){
        list.forEach(n => n.read = true);
        saveNotifications(list);
        updateBadge(container);
        // re-render to update styles
        renderDropdown(container);
      }
    });

    container.appendChild(dropdown);
  }
  function updateBadge(container){
    const badge = container.querySelector('.notif-count-badge');
    const count = getUnreadCount();
    if (badge) badge.textContent = count;
    badge.style.display = count > 0 ? 'flex' : 'none';
  }
  function escapeHtml(s){
    if (!s) return '';
    return s.replace(/[&<>\"']/g, function(c){
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c];
    });
  }

  document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.notif-container').forEach(container => {
      // ensure badge exists
      const badge = container.querySelector('.notif-count-badge');
      if (badge) badge.style.display = 'none';

      const bell = container.querySelector('.notif-bell');
      if (!bell) return;

      updateBadge(container);

      bell.addEventListener('click', function(e){
        e.stopPropagation();
        const existing = container.querySelector('.notif-dropdown');
        if (existing) {
          existing.remove();
        } else {
          renderDropdown(container);
        }
      });

      // clicking outside closes any open dropdown
      document.addEventListener('click', function(){
        const existing = container.querySelector('.notif-dropdown');
        if (existing) existing.remove();
      });
    });

    // If no notifications exist, create some sample ones for demo
    if (!localStorage.getItem('notifications')){
      const sample = [
        { id: 1, title: 'Welcome!', body: 'Thanks for visiting Made in Juan.', date: new Date().toISOString(), read: false },
        { id: 2, title: 'New Product', body: 'We added a new product today — check it out!', date: new Date().toISOString(), read: false }
      ];
      saveNotifications(sample);
      // Update badges after creating
      document.querySelectorAll('.notif-container').forEach(updateBadge);
    }
  });
})();
