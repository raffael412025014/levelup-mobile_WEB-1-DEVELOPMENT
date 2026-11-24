// Goal Planner (halaman Goals): hanya menambah tujuan ke daftar di halaman ini.
var form = document.getElementById('goal-form');
if (form) {
  var list = document.getElementById('goal-list');
  var input = document.getElementById('goal-title');

  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var text = input.value.trim();
    if (!text) return;
    var li = document.createElement('li');
    li.textContent = text;
    list.appendChild(li);
    input.value = '';
  });
}