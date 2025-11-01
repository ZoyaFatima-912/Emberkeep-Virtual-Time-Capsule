
require('dotenv').config();
const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const mysql = require('mysql2/promise');
const crypto = require('crypto');

const PORT = process.env.PORT || 3000;
const DB_HOST = process.env.DB_HOST || 'localhost';
const DB_USER = process.env.DB_USER || 'root';
const DB_PASS = process.env.DB_PASS || '';
const DB_NAME = process.env.DB_NAME || 'emberkeep';
const SOCKET_SECRET = process.env.SOCKET_SECRET || 'CHANGE_THIS_TO_A_RANDOM_SECRET';

const app = express();
const server = http.createServer(app);
const io = new Server(server, {
  cors: {
    origin: true,
    credentials: true
  }
});


const pool = mysql.createPool({
  host: DB_HOST,
  user: DB_USER,
  password: DB_PASS,
  database: DB_NAME,
  waitForConnections: true,
  connectionLimit: 10,
  queueLimit: 0
});


app.get('/', (req, res) => res.send('Emberkeep Chat Server running'));


app.get('/history/:room', async (req, res) => {
  const room = parseInt(req.params.room);
  if (!room) return res.json({ success: false, error: 'Invalid room' });
  try {
    const [rows] = await pool.query(
      `SELECT m.*, u.username as sender_name
       FROM messages m
       LEFT JOIN user_info u ON u.id = m.sender_id
       WHERE m.room_id = ? ORDER BY m.created_at DESC LIMIT 50`, [room]
    );
    res.json({ success: true, messages: rows });
  } catch (err) {
    res.json({ success: false, error: err.message });
  }
});


io.use(async (socket, next) => {
  try {
    const auth = socket.handshake.auth || {};
    const token = auth.token;
    const user_id = parseInt(auth.user_id);
    const room_id = parseInt(auth.room_id);

    if (!token || !user_id || !room_id) {
      return next(new Error('Authentication missing'));
    }

   
    const expected = crypto.createHmac('sha256', SOCKET_SECRET).update(user_id + ':' + room_id).digest('hex');
    if (expected !== token) return next(new Error('Invalid auth token'));

    
    const [rows] = await pool.query('SELECT id FROM participants WHERE room_id = ? AND user_id = ? LIMIT 1', [room_id, user_id]);
    if (!rows || rows.length === 0) {
      return next(new Error('Not a participant in this room'));
    }

    socket.data.user_id = user_id;
    socket.data.room_id = room_id;
    next();
  } catch (err) {
    next(new Error('Auth error: ' + err.message));
  }
});


io.on('connection', async (socket) => {
  const user_id = socket.data.user_id;
  const room_id = socket.data.room_id;

  console.log('Socket connected', socket.id, 'user', user_id, 'room', room_id);

  
  socket.join('room_' + room_id);

  
  try {
    const [rows] = await pool.query(
      `SELECT m.*, u.username as sender_name
       FROM messages m
       LEFT JOIN user_info u ON u.id = m.sender_id
       WHERE m.room_id = ? ORDER BY m.created_at DESC LIMIT 50`, [room_id]
    );
    socket.emit('history', { room_id, messages: rows });
  } catch (err) {
    console.error('History fetch error', err);
  }

 
  socket.on('message', async (payload) => {
    try {
      const content = (payload && payload.content) ? payload.content.toString().trim() : '';
      if (!content) return;
     
      const [res] = await pool.query('INSERT INTO messages (room_id, sender_id, content, content_type) VALUES (?, ?, ?, ?)', [room_id, user_id, content, 'text']);
      const insertedId = res.insertId;
     
      const [rows] = await pool.query('SELECT m.*, u.username as sender_name FROM messages m LEFT JOIN user_info u ON u.id = m.sender_id WHERE m.id = ? LIMIT 1', [insertedId]);
      const msg = rows && rows[0] ? rows[0] : null;
     
      io.to('room_' + room_id).emit('new_message', msg);
    } catch (err) {
      console.error('Message error', err);
    }
  });

  socket.on('disconnect', () => {
    console.log('Socket disconnected', socket.id);
  });
});

server.listen(PORT, () => {
  console.log(`Chat server running on port ${PORT}`);
});
