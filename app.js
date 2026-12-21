(function () {
  const dishes = [...document.querySelectorAll('.dish')];
  const list = document.getElementById('cartList');
  const totalEl = document.getElementById('cartTotal');
  const submit = document.getElementById('submitBtn');
  const bar = document.getElementById('bar');
  const barTotal = document.getElementById('barTotal');
  const barCount = document.getElementById('barCount');
  const qty = {};
  const fmt = n => n.toLocaleString('th-TH');

  function setQ(id, v) { qty[id] = Math.max(0, Math.min(99, v)); render(); }

  dishes.forEach(d => {
    const id = d.dataset.id;
    qty[id] = 0;
    d.querySelector('.add').addEventListener('click', () => setQ(id, 1));
    d.querySelector('.plus').addEventListener('click', () => setQ(id, qty[id] + 1));
    d.querySelector('.minus').addEventListener('click', () => setQ(id, qty[id] - 1));
  });

  function render() {
    let total = 0, count = 0;
    list.replaceChildren();
    dishes.forEach(d => {
      const id = d.dataset.id, q = qty[id];
      d.querySelector('.add').hidden = q > 0;
      d.querySelector('.step').hidden = q === 0;
      d.querySelector('.q').textContent = q;
      d.querySelector('input').value = q;
      if (q > 0) {
        const price = Number(d.dataset.price);
        total += price * q; count += q;
        const li = document.createElement('li');
        const a = document.createElement('span');
        a.textContent = d.dataset.name + ' × ' + q;
        const b = document.createElement('span');
        b.textContent = fmt(price * q);
        li.append(a, b);
        list.append(li);
      }
    });
    if (count === 0) {
      const li = document.createElement('li');
      li.className = 'empty';
      li.textContent = 'ยังไม่ได้เลือกเมนู กดปุ่ม "เพิ่ม" ที่เมนูที่ต้องการ';
      list.append(li);
    }
    totalEl.textContent = fmt(total) + ' บาท';
    submit.disabled = count === 0;
    barTotal.textContent = fmt(total) + ' บาท';
    barCount.textContent = count + ' รายการ';
    bar.classList.toggle('show', count > 0);
  }
  render();
})();
