// ============================================================
// SWCMS Backend — server.js
// Municipality of Balilihan, Bohol
// ============================================================
const express     = require('express');
const cors        = require('cors');
const helmet      = require('helmet');
const morgan      = require('morgan');
const dotenv      = require('dotenv');

dotenv.config();

const app  = express();
const PORT = process.env.PORT || 3000;

// ── Middleware ──
app.use(cors({ origin: '*', methods: ['GET','POST','PUT','PATCH','DELETE'] }));
app.use(helmet({ contentSecurityPolicy: false }));
app.use(morgan('dev'));
app.use(express.json({ limit: '10mb' }));
app.use(express.urlencoded({ extended: true }));

// ── Routes ──
app.use('/api/auth',          require('./routes/auth'));
app.use('/api/dashboard',     require('./routes/dashboard'));
app.use('/api/faced',         require('./routes/faced'));
app.use('/api/aics',          require('./routes/aics'));
app.use('/api/senior',        require('./routes/senior'));
app.use('/api/solo-parent',   require('./routes/solo_parent'));
app.use('/api/eccd',          require('./routes/eccd'));
app.use('/api/pwd',           require('./routes/pwd'));
app.use('/api/reports',       require('./routes/reports'));
app.use('/api/search',        require('./routes/search'));
app.use('/api/family-profile',require('./routes/family_profile'));
app.use('/api/users',         require('./routes/users'));

// ── Health check ──
app.get('/api/health', (req, res) => res.json({ status: 'OK', system: 'SWCMS', municipality: 'Balilihan, Bohol', timestamp: new Date() }));

// ── 404 ──
app.use((req, res) => res.status(404).json({ success: false, message: 'Route not found' }));

// ── Error handler ──
app.use((err, req, res, next) => {
  console.error(err.stack);
  res.status(500).json({ success: false, message: err.message || 'Internal Server Error' });
});

app.listen(PORT, () => {
  console.log(`\n🏛️  SWCMS Backend running on http://localhost:${PORT}`);
  console.log(`📍 Municipality of Balilihan, Bohol`);
  console.log(`📋 API Docs: http://localhost:${PORT}/api/health\n`);
});

module.exports = app;