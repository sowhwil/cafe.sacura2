async function loadGallery() {
    try {
      const res = await fetch('gallery_list.php');
      const files = await res.json();
      const container = document.getElementById('gallery');
      if (!container) return;
      container.innerHTML = '';
      files.reverse().forEach(fn => {
        const div = document.createElement('div');
        div.className = 'gallery-item';
        const img = document.createElement('img');
        img.src = 'uploads/' + fn;
        img.alt = fn;
        div.appendChild(img);
        container.appendChild(div);
      });
    } catch (e) {
      console.error(e);
    }
  }
  