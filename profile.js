// Profile page functionality
document.addEventListener("DOMContentLoaded", () => {
  // Tab switching functionality
  const tabButtons = document.querySelectorAll(".tab-btn")
  const tabContents = document.querySelectorAll(".tab-content")

  tabButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const targetTab = button.getAttribute("data-tab")

      // Remove active class from all tabs and contents
      tabButtons.forEach((btn) => btn.classList.remove("active"))
      tabContents.forEach((content) => content.classList.remove("active"))

      // Add active class to clicked tab and corresponding content
      button.classList.add("active")
      document.getElementById(targetTab).classList.add("active")
    })
  })

  // Avatar edit functionality
  const avatarEditBtn = document.querySelector(".avatar-edit-btn")
  if (avatarEditBtn) {
    avatarEditBtn.addEventListener("click", () => {
      // Create file input for avatar upload
      const fileInput = document.createElement("input")
      fileInput.type = "file"
      fileInput.accept = "image/*"
      fileInput.style.display = "none"

      fileInput.addEventListener("change", (e) => {
        const file = e.target.files[0]
        if (file) {
          const reader = new FileReader()
          reader.onload = (e) => {
            document.querySelector(".avatar-img").src = e.target.result
          }
          reader.readAsDataURL(file)
        }
      })

      document.body.appendChild(fileInput)
      fileInput.click()
      document.body.removeChild(fileInput)
    })
  }

  // Download history interactions
  const downloadItems = document.querySelectorAll(".download-item")
  downloadItems.forEach((item) => {
    item.addEventListener("click", () => {
      const title = item.querySelector(".download-title").textContent
      alert(`Re-download: ${title}`)
    })
  })

  // Settings form handling
  const settingsForm = document.querySelector(".settings-form")
  if (settingsForm) {
    const saveButton = settingsForm.querySelector(".btn-primary")
    if (saveButton) {
      saveButton.addEventListener("click", (e) => {
        e.preventDefault()

        // Simulate saving settings
        const originalText = saveButton.textContent
        saveButton.textContent = "Saving..."
        saveButton.disabled = true

        setTimeout(() => {
          saveButton.textContent = "Saved!"
          setTimeout(() => {
            saveButton.textContent = originalText
            saveButton.disabled = false
          }, 1000)
        }, 1500)
      })
    }
  }

  // Subscription action buttons
  const buyCreditsBtn = document.querySelector(".subscription-actions .btn-primary")
  const upgradeBtn = document.querySelector(".subscription-actions .btn-secondary")

  if (buyCreditsBtn) {
    buyCreditsBtn.addEventListener("click", () => {
      alert("Redirecting to credit purchase page...\n\nCredit packages:\n• 100 credits - $9.99\n• 500 credits - $39.99\n• 1000 credits - $69.99")
    })
  }

  if (upgradeBtn) {
    upgradeBtn.addEventListener("click", () => {
      alert("Redirecting to plan upgrade page...\n\nAvailable plans:\n• Premium Monthly - $14.99/month\n• Premium Annual - $149.99/year\n• Premium Family - $22.99/month")
    })
  }

  // Animate credits counter on page load
  const creditsNumber = document.querySelector(".credits-number")
  if (creditsNumber) {
    const finalValue = Number.parseInt(creditsNumber.textContent)
    let currentValue = 0
    const increment = finalValue / 50

    const counter = setInterval(() => {
      currentValue += increment
      if (currentValue >= finalValue) {
        creditsNumber.textContent = finalValue
        clearInterval(counter)
      } else {
        creditsNumber.textContent = Math.floor(currentValue)
      }
    }, 30)
  }
})
