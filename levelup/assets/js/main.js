// Goal Planner (halaman Goals): hanya menambah tujuan ke daftar di halaman ini.
var form = document.getElementById('goal-form');
if (form) {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var input = document.getElementById('goal-title');
    var li = document.createElement('li');
    li.textContent = input.value;
    document.getElementById('goal-list').appendChild(li);
    input.value = '';
  });
}