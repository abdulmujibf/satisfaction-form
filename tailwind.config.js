export default {
  theme: {
    extend: {
      fontFamily: {
        sans: ["Inter", "sans-serif"],
      },
      colors: {
        // Primary theme changed to a deep red (#c62828) per request
        primary: {
          50: "#fff5f5",
          100: "#fee2e2",
          500: "#c62828",
          600: "#b71c1c",
          700: "#9a1a1a",
          900: "#4a0b0b",
        },
      },
      animation: {
        float: "float 6s ease-in-out infinite",
        "float-delayed": "float 6s ease-in-out 3s infinite",
      },
      keyframes: {
        float: {
          "0%, 100%": { transform: "translateY(0)" },
          "50%": { transform: "translateY(-20px)" },
        },
      },
    },
  },
};
