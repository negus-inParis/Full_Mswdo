// backend/routes/search.js
const express = require('express');
const router  = express.Router();
const db      = require('../models/db');
const { authMiddleware } = require('./middleware');

router.use(authMiddleware);

// GET /api/search?q=keyword
// Searches FACED table by name → returns family_id for profile linking
router.get('/', async (req, res) => {
  const { q = '' } = req.query;
  if (!q || q.trim().length < 2) return res.json([]);
  const s = `%${q.trim()}%`;
  try {
    const [rows] = await db.query(`
      SELECT f.family_id,
        CONCAT(f.last_name, ', ', f.first_name, ' ', IFNULL(f.middle_name,'')) AS full_name,
        f.barangay,
        f.contact_primary,
        (SELECT COUNT(*) FROM faced_members fm WHERE fm.family_id = f.family_id) AS member_count
      FROM faced f
      WHERE f.is_deleted = 0
        AND (f.last_name LIKE ? OR f.first_name LIKE ? OR f.middle_name LIKE ?
             OR CONCAT(f.last_name,' ',f.first_name) LIKE ?
             OR CONCAT(f.first_name,' ',f.last_name) LIKE ?)
      ORDER BY f.last_name ASC
      LIMIT 10`,
      [s, s, s, s, s]
    );
    res.json(rows);
  } catch (err) { res.status(500).json({ message: err.message }); }
});

module.exports = router;