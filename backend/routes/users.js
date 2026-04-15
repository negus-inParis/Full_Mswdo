// backend/routes/users.js
const express = require('express');
const router  = express.Router();
const bcrypt  = require('bcrypt');
const db      = require('../models/db');
const { authMiddleware, adminOnly } = require('./middleware');

router.use(authMiddleware);

// GET /api/users
router.get('/', adminOnly, async (req, res) => {
  try {
    const [rows] = await db.query(
      'SELECT user_id, name, email, role, is_active, created_at FROM users ORDER BY name ASC'
    );
    res.json({ data: rows, total: rows.length });
  } catch (err) { res.status(500).json({ message: err.message }); }
});

// GET /api/users/:id
router.get('/:id', adminOnly, async (req, res) => {
  try {
    const [[user]] = await db.query(
      'SELECT user_id, name, email, role, is_active, created_at FROM users WHERE user_id=?',
      [req.params.id]
    );
    if (!user) return res.status(404).json({ message: 'User not found' });
    res.json({ data: user });
  } catch (err) { res.status(500).json({ message: err.message }); }
});

// POST /api/users — create new user
router.post('/', adminOnly, async (req, res) => {
  const { name, email, password, role = 'Staff' } = req.body;
  if (!name || !email || !password) return res.status(400).json({ message: 'Name, email, and password are required' });
  try {
    const [[existing]] = await db.query('SELECT user_id FROM users WHERE email=?', [email]);
    if (existing) return res.status(409).json({ message: 'Email already in use' });
    const hash = await bcrypt.hash(password, 10);
    const [result] = await db.query(
      'INSERT INTO users (name, email, password_hash, role) VALUES (?,?,?,?)',
      [name, email, hash, role]
    );
    res.status(201).json({ message: 'User created', user_id: result.insertId });
  } catch (err) { res.status(500).json({ message: err.message }); }
});

// PUT /api/users/:id — update user info
router.put('/:id', adminOnly, async (req, res) => {
  const { name, email, role, is_active } = req.body;
  try {
    await db.query(
      'UPDATE users SET name=?, email=?, role=?, is_active=? WHERE user_id=?',
      [name, email, role, is_active !== undefined ? is_active : 1, req.params.id]
    );
    res.json({ message: 'User updated' });
  } catch (err) { res.status(500).json({ message: err.message }); }
});

// PUT /api/users/:id/password — change password
router.put('/:id/password', adminOnly, async (req, res) => {
  const { new_password } = req.body;
  if (!new_password || new_password.length < 6) return res.status(400).json({ message: 'Password must be at least 6 characters' });
  try {
    const hash = await bcrypt.hash(new_password, 10);
    await db.query('UPDATE users SET password_hash=? WHERE user_id=?', [hash, req.params.id]);
    res.json({ message: 'Password updated' });
  } catch (err) { res.status(500).json({ message: err.message }); }
});

// PUT /api/users/profile/me — current user changes own password
router.put('/profile/me', async (req, res) => {
  const { current_password, new_password } = req.body;
  try {
    const [[user]] = await db.query('SELECT * FROM users WHERE user_id=?', [req.user.user_id]);
    const match = await bcrypt.compare(current_password, user.password_hash);
    if (!match) return res.status(400).json({ message: 'Current password is incorrect' });
    const hash = await bcrypt.hash(new_password, 10);
    await db.query('UPDATE users SET password_hash=? WHERE user_id=?', [hash, req.user.user_id]);
    res.json({ message: 'Password changed successfully' });
  } catch (err) { res.status(500).json({ message: err.message }); }
});

// DELETE /api/users/:id — deactivate (soft)
router.delete('/:id', adminOnly, async (req, res) => {
  if (parseInt(req.params.id) === req.user.user_id) return res.status(400).json({ message: 'Cannot deactivate your own account' });
  try {
    await db.query('UPDATE users SET is_active=0 WHERE user_id=?', [req.params.id]);
    res.json({ message: 'User deactivated' });
  } catch (err) { res.status(500).json({ message: err.message }); }
});

module.exports = router;