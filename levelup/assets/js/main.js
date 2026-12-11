// Dark mode: pulihkan pilihan terakhir saat halaman dibuka
if (localStorage.getItem('dark') === 'true') {
  document.body.classList.add('dark');
}

// Goal Planner: tambah tujuan dan simpan, supaya tetap ada setelah refresh
var form = document.getElementById('goal-form');
if (form) {
  var list = document.getElementById('goal-list');
  var goals = JSON.parse(localStorage.getItem('goals')) || [];

  // Fungsi untuk menampilkan satu tujuan ke daftar
  var show = function (text) {
    var li = document.createElement('li');
    li.textContent = text;
    list.appendChild(li);
  };

  // Tampilkan tujuan yang sudah tersimpan saat halaman dibuka
  goals.forEach(show);

  form.onsubmit = function (e) {
    e.preventDefault();
    var input = document.getElementById('goal-title');
    show(input.value);
    goals.push(input.value);
    localStorage.setItem('goals', JSON.stringify(goals));
    input.value = '';
  };
}