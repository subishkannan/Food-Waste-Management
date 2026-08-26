const express = require("express");
const mongoose = require("mongoose");
const bodyParser = require("body-parser");
const cors = require("cors");
const path = require("path");
require("dotenv").config();

const app = express();

// ================= Middleware =================
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));
app.use(cors());

// ================= MongoDB Connection =================
mongoose
  .connect(process.env.MONGO_URI || "mongodb://127.0.0.1:27017/kindify", {
    useNewUrlParser: true,
    useUnifiedTopology: true,
  })
  .then(() => console.log("✅ MongoDB Connected"))
  .catch((err) => console.error("❌ DB Error:", err));

// ================= Schemas =================
const UserSchema = new mongoose.Schema({
  name: { type: String, required: true },
  email: { type: String, required: true, unique: true },
  password: { type: String, required: true }, // ⚠️ should hash in production
  phone: String,
  address: String,
});

const DonationSchema = new mongoose.Schema({
  donorName: { type: String, required: true },
  foodType: { type: String, required: true },
  quantity: { type: Number, required: true },
  date: { type: Date, default: Date.now },
});

const User = mongoose.model("User", UserSchema);
const Donation = mongoose.model("Donation", DonationSchema);

// ================= API Routes =================

// ✅ Register User
app.post("/api/register", async (req, res) => {
  try {
    const { name, email, password, phone, address } = req.body;

    // Check if user already exists
    const existingUser = await User.findOne({ email });
    if (existingUser) {
      return res.status(400).json({ status: "error", error: "❌ Email already registered" });
    }

    const newUser = new User({ name, email, password, phone, address });
    await newUser.save();
    res.json({ status: "success", message: "✅ User registered successfully!" });
  } catch (err) {
    res.status(500).json({ status: "error", error: err.message });
  }
});

// ✅ Sign In
app.post("/api/signin", async (req, res) => {
  try {
    const { email, password } = req.body;
    const user = await User.findOne({ email, password });

    if (!user) {
      return res.status(401).json({ status: "error", error: "❌ Invalid credentials" });
    }

    res.json({ status: "success", message: "✅ Login successful", user });
  } catch (err) {
    res.status(500).json({ status: "error", error: err.message });
  }
});

// ✅ Donate Food
app.post("/api/donate", async (req, res) => {
  try {
    const { donorName, foodType, quantity } = req.body;
    const donation = new Donation({ donorName, foodType, quantity });
    await donation.save();
    res.json({ status: "success", message: "✅ Food donation recorded!" });
  } catch (err) {
    res.status(500).json({ status: "error", error: err.message });
  }
});

// ✅ Get Donations
app.get("/api/donations", async (req, res) => {
  try {
    const donations = await Donation.find().sort({ date: -1 });
    res.json({ status: "success", donations });
  } catch (err) {
    res.status(500).json({ status: "error", error: err.message });
  }
});

// ================= Serve Frontend =================
app.use(express.static(path.join(__dirname, "public")));

app.get("/", (req, res) => {
  res.sendFile(path.join(__dirname, "public", "index.html"));
});

// ================= Server Start =================
const PORT = process.env.PORT || 5000;
app.listen(PORT, () => console.log(`🚀 Server running on http://localhost:${PORT}`));
