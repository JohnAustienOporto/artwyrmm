// Gallery slider functionality
document.addEventListener("DOMContentLoaded", () => {
  // Session-aware navbar: fetch session info and update nav buttons
  function escapeHtml(str) {
    return String(str)
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#39;')
  }
  fetch('session_info.php', { credentials: 'same-origin' })
    .then((r) => (r.ok ? r.json() : null))
    .then((data) => {
      if (!data) return
      const navButtons = document.querySelectorAll('.nav-buttons')
      navButtons.forEach((container) => {
        if (data.logged_in) {
          const username = escapeHtml(data.username || 'User')
          container.innerHTML = `
            <span class=\"nav-user\">Hello, ${username}</span>
            <button class=\"btn-secondary\" onclick=\"window.location.href='dashboard.php'\">Dashboard</button>
            <button class=\"btn-secondary\" onclick=\"window.location.href='logout.php'\">Logout</button>
          `
        }
      })
    })
    .catch(() => {/* ignore if not available */})
  const sliderImages = document.querySelectorAll(".slider-image")
  const thumbnails = document.querySelectorAll(".thumbnail")
  const prevBtn = document.querySelector(".slider-btn.prev")
  const nextBtn = document.querySelector(".slider-btn.next")

  let currentIndex = 0

  function showImage(index) {
    sliderImages.forEach((img, i) => {
      img.classList.toggle("active", i === index)
    })
    thumbnails.forEach((thumb, i) => {
      thumb.classList.toggle("active", i === index)
    })
  }

  if (prevBtn && nextBtn) {
    prevBtn.addEventListener("click", () => {
      currentIndex = (currentIndex - 1 + sliderImages.length) % sliderImages.length
      showImage(currentIndex)
    })

    nextBtn.addEventListener("click", () => {
      currentIndex = (currentIndex + 1) % sliderImages.length
      showImage(currentIndex)
    })
  }

  thumbnails.forEach((thumb, index) => {
    thumb.addEventListener("click", () => {
      currentIndex = index
      showImage(currentIndex)
    })
  })

  // Search functionality
  const searchInputs = document.querySelectorAll(".search-input, .hero-search input")
  const searchButtons = document.querySelectorAll(".search-btn, .hero-search button")

  searchButtons.forEach((btn, index) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault()
      const query = searchInputs[index].value
      if (query.trim()) {
        window.location.href = `search-results.html?q=${encodeURIComponent(query)}`
      }
    })
  })

  searchInputs.forEach((input, index) => {
    input.addEventListener("keypress", (e) => {
      if (e.key === "Enter") {
        e.preventDefault()
        const query = input.value
        if (query.trim()) {
          window.location.href = `search-results.html?q=${encodeURIComponent(query)}`
        }
      }
    })
  })
})
