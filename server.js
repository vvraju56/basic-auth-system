const express = require('express');
const bodyParser = require('body-parser');
const bcrypt = require('bcrypt');
const path = require('path');
const crypto = require('crypto');
const fs = require('fs');

const app = express();
app.use(bodyParser.json());
app.use(express.static(__dirname));

const DATA_FILE = 'users.json';

function loadUsers() {
    try {
        if (fs.existsSync(DATA_FILE)) {
            return JSON.parse(fs.readFileSync(DATA_FILE, 'utf8'));
        }
    } catch (err) {
        console.log('No existing users file');
    }
    return [];
}

function saveUsers(users) {
    fs.writeFileSync(DATA_FILE, JSON.stringify(users, null, 2));
}

// Register Endpoint
app.post('/php/register.php', async (req, res) => {
    try {
        const { username, email, password } = req.body;
        
        if (!username || !email || !password) {
            return res.json({ success: false, message: 'All fields are required' });
        }

        if (!email.includes('@')) {
            return res.json({ success: false, message: 'Invalid email format' });
        }

        if (password.length < 6) {
            return res.json({ success: false, message: 'Password must be at least 6 characters' });
        }

        const users = loadUsers();
        
        if (users.find(u => u.email === email)) {
            return res.json({ success: false, message: 'Email already registered' });
        }

        const hashedPassword = await bcrypt.hash(password, 10);
        
        users.push({
            id: Date.now(),
            username,
            email,
            password: hashedPassword,
            created_at: new Date().toISOString()
        });
        
        saveUsers(users);

        res.json({ success: true, message: 'Registration successful! Please login.' });
    } catch (err) {
        console.error(err);
        res.json({ success: false, message: 'Registration failed' });
    }
});

// Login Endpoint
app.post('/php/login.php', async (req, res) => {
    try {
        const { email, password } = req.body;
        
        if (!email || !password) {
            return res.json({ success: false, message: 'Email and password are required' });
        }

        const users = loadUsers();
        const user = users.find(u => u.email === email);

        if (!user) {
            return res.json({ success: false, message: 'Invalid email or password' });
        }

        const isValid = await bcrypt.compare(password, user.password);

        if (!isValid) {
            return res.json({ success: false, message: 'Invalid email or password' });
        }

        const token = crypto.randomBytes(32).toString('hex');

        res.json({ 
            success: true, 
            message: 'Login successful',
            token: token,
            email: email,
            username: user.username
        });
    } catch (err) {
        console.error(err);
        res.json({ success: false, message: 'Login failed' });
    }
});

// Profile Endpoint
app.post('/php/profile.php', async (req, res) => {
    try {
        const { token, email } = req.body;
        
        if (!token || !email) {
            return res.json({ success: false, message: 'Token and email are required' });
        }

        const users = loadUsers();
        const user = users.find(u => u.email === email);

        res.json({ 
            success: true, 
            message: 'Profile loaded successfully',
            profile: user || null
        });
    } catch (err) {
        console.error(err);
        res.json({ success: false, message: 'Failed to load profile' });
    }
});

// Update Profile Endpoint
app.post('/php/update_profile.php', async (req, res) => {
    try {
        const { token, email, age, dob, contact } = req.body;
        
        if (!token || !email) {
            return res.json({ success: false, message: 'Token and email are required' });
        }

        const users = loadUsers();
        const userIndex = users.findIndex(u => u.email === email);

        if (userIndex !== -1) {
            users[userIndex] = { ...users[userIndex], age, dob, contact };
            saveUsers(users);
        }

        res.json({ success: true, message: 'Profile updated successfully' });
    } catch (err) {
        console.error(err);
        res.json({ success: false, message: 'Failed to update profile' });
    }
});

// Serve HTML files
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'register.html'));
});

app.get('/register.html', (req, res) => {
    res.sendFile(path.join(__dirname, 'register.html'));
});

app.get('/login.html', (req, res) => {
    res.sendFile(path.join(__dirname, 'login.html'));
});

app.get('/profile.html', (req, res) => {
    res.sendFile(path.join(__dirname, 'profile.html'));
});

const PORT = 8000;
app.listen(PORT, () => {
    console.log(`Server running at http://localhost:${PORT}`);
    console.log(`
=======================================
   Auth System - Running!
======================================

Open in browser:
  http://localhost:${PORT}/register.html
    `);
});
