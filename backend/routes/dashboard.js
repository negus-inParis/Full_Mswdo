// backend/routes/dashboard.js
const express = require('express');
const router  = express.Router();
const db      = require('../models/db');
const { authMiddleware } = require('./middleware');

router.use(authMiddleware);

// GET /api/dashboard
router.get('/', async (req, res) => {
  const { barangay = '' } = req.query;
  try {
    let bCond = barangay ? `AND f.barangay = ${db.escape(barangay)}` : '';
    let bCondA = barangay ? `AND a.barangay = ${db.escape(barangay)}` : '';
    let bCondS = barangay ? `AND s.barangay = ${db.escape(barangay)}` : '';
    let bCondSP = barangay ? `AND sp.barangay = ${db.escape(barangay)}` : '';
    let bCondE = barangay ? `AND e.child_barangay = ${db.escape(barangay)}` : '';
    let bCondP = barangay ? `AND p.barangay = ${db.escape(barangay)}` : '';

    const [[{total_families}]] = await db.query(`SELECT COUNT(*) AS total_families FROM faced f WHERE f.is_deleted=0 ${bCond}`);
    const [[{total_beneficiaries}]] = await db.query(`SELECT COALESCE(SUM(fm.cnt),0) AS total_beneficiaries FROM (SELECT family_id, COUNT(*)+1 AS cnt FROM faced_members GROUP BY family_id) fm JOIN faced f ON f.family_id=fm.family_id WHERE f.is_deleted=0`);
    const [[{total_aics}]] = await db.query(`SELECT COUNT(*) AS total_aics FROM aics a WHERE a.is_deleted=0 ${bCondA}`);
    const [[{total_senior}]] = await db.query(`SELECT COUNT(*) AS total_senior FROM senior s WHERE s.is_deleted=0 AND s.status='Active' ${bCondS}`);
    const [[{total_deceased}]] = await db.query(`SELECT COUNT(*) AS total_deceased FROM senior s WHERE s.is_deleted=0 AND s.status='Deceased' ${bCondS}`);
    const [[{total_solo}]] = await db.query(`SELECT COUNT(*) AS total_solo FROM solo_parent sp WHERE sp.is_deleted=0 ${bCondSP}`);
    const [[{total_eccd}]] = await db.query(`SELECT COUNT(*) AS total_eccd FROM eccd e WHERE e.is_deleted=0 ${bCondE}`);
    const [[{total_pwd}]] = await db.query(`SELECT COUNT(*) AS total_pwd FROM pwd p WHERE p.is_deleted=0 ${bCondP}`);

    // Status counts (AICS only)
    const [[{total_pending}]]  = await db.query(`SELECT COUNT(*) AS total_pending  FROM aics WHERE is_deleted=0 AND status='Pending'`);
    const [[{total_approved}]] = await db.query(`SELECT COUNT(*) AS total_approved FROM aics WHERE is_deleted=0 AND status='Approved'`);
    const [[{total_released}]] = await db.query(`SELECT COUNT(*) AS total_released FROM aics WHERE is_deleted=0 AND status='Released'`);
    const [[{total_rejected}]] = await db.query(`SELECT COUNT(*) AS total_rejected FROM aics WHERE is_deleted=0 AND status='Rejected'`);

    // Recent AICS
    const [recent_aics] = await db.query(`
      SELECT a.date, CONCAT(a.client_last_name,', ',a.client_first_name) AS client,
        a.assistance_type AS assistance, a.amount, a.status
      FROM aics a WHERE a.is_deleted=0 ORDER BY a.date DESC LIMIT 6`);

    // Recent assistance (combined)
    const [recent_assistance] = await db.query(`
      (SELECT a.date, CONCAT(f.last_name,', ',f.first_name) AS family_name, 'AICS' AS module,
        a.assistance_type AS assistance_type, a.amount, a.status
       FROM aics a LEFT JOIN faced f ON f.family_id=a.family_id WHERE a.is_deleted=0 ORDER BY a.date DESC LIMIT 5)
      UNION ALL
      (SELECT fa.date, CONCAT(f.last_name,', ',f.first_name) AS family_name, 'FACED' AS module,
        fa.assistance_type, fa.cost AS amount, 'Released' AS status
       FROM faced_assistance fa JOIN faced f ON f.family_id=fa.family_id ORDER BY fa.date DESC LIMIT 3)
      ORDER BY date DESC LIMIT 8`);

    // AICS logbook recent
    const [logbook] = await db.query(`SELECT * FROM aics_logbook ORDER BY logged_at DESC LIMIT 10`);

    // Monthly summary (current year)
    const year = new Date().getFullYear();
    const [monthly] = await db.query(`
      SELECT MONTH(date) AS month,
        SUM(CASE WHEN 1=1 THEN 1 ELSE 0 END) AS total
      FROM aics WHERE is_deleted=0 AND YEAR(date)=?
      GROUP BY MONTH(date) ORDER BY month`, [year]);

    // Barangay stats
    const [barangay_stats] = await db.query(`
      SELECT f.barangay,
        COUNT(DISTINCT f.family_id) AS families,
        COUNT(DISTINCT a.aics_id) AS aics,
        COUNT(DISTINCT s.senior_id) AS senior,
        COUNT(DISTINCT sp.solo_id) AS solo,
        COUNT(DISTINCT e.eccd_id) AS eccd,
        COUNT(DISTINCT p.pwd_id) AS pwd
      FROM faced f
      LEFT JOIN aics a ON a.family_id=f.family_id AND a.is_deleted=0
      LEFT JOIN senior s ON s.family_id=f.family_id AND s.is_deleted=0
      LEFT JOIN solo_parent sp ON sp.family_id=f.family_id AND sp.is_deleted=0
      LEFT JOIN eccd e ON e.family_id=f.family_id AND e.is_deleted=0
      LEFT JOIN pwd p ON p.family_id=f.family_id AND p.is_deleted=0
      WHERE f.is_deleted=0
      GROUP BY f.barangay ORDER BY families DESC LIMIT 10`);

    res.json({
      data: {
        total_families, total_beneficiaries,
        total_aics, total_senior, total_deceased,
        total_solo, total_eccd, total_pwd,
        total_pending, total_approved, total_released, total_rejected,
        recent_aics, recent_assistance, logbook, monthly_summary: monthly, barangay_stats
      }
    });
  } catch (err) { res.status(500).json({ message: err.message }); }
});

// GET /api/dashboard/monthly
router.get('/monthly', async (req, res) => {
  const year = req.query.year || new Date().getFullYear();
  try {
    const [rows] = await db.query(
      `SELECT MONTH(date) AS month, COUNT(*) AS total FROM aics WHERE is_deleted=0 AND YEAR(date)=? GROUP BY MONTH(date)`,
      [year]
    );
    res.json({ data: rows });
  } catch (err) { res.status(500).json({ message: err.message }); }
});

module.exports = router;