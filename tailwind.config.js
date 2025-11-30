module.exports = {
  content: [
    "./*.php",
    "./**/*.php",
    "./*.html",
    "./**/*.html",
  ],
  theme: {
    container: {
      center: true,
      padding: "1rem"
    },
    extend: {
      colors: {
        pinkPrimary: "#ff4f9a",
        pinkDark: "#c2185b",
        darkBg: "#0d0d0d",
        darkCard: "#151515",
        softPink: "#ffbcd4",
        softGray: "#b8b8b8"
      },
      fontFamily: {
        sans: ["Poppins", "sans-serif"],
      },
      boxShadow: {
        pink: "0 4px 20px rgba(255, 79, 154, 0.25)",
        pinkHover: "0 6px 30px rgba(255, 79, 154, 0.4)"
      },
      borderRadius: {
        xl: "18px",
        "2xl": "28px",
      }
    },
  },
  plugins: [],
}
