require('dotenv').config();
const express = require('express');
const bodyParser = require('body-parser');
const session = require('express-session');
const mysql = require('mysql2');
const path = require('path');
const Groq = require('groq-sdk');

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(bodyParser.urlencoded({ extended: true }));
app.use(bodyParser.json());
app.use(express.static(path.join(__dirname, 'public')));
app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

app.use(session({
    secret: 'kiit_frames_secret',
    resave: false,
    saveUninitialized: true
}));

// Database Connection
const db = mysql.createConnection({
    host: process.env.DB_HOST || 'localhost',
    user: process.env.DB_USER || 'root',
    password: process.env.DB_PASSWORD || '',
    database: process.env.DB_NAME || 'kiit_frames'
});

db.connect((err) => {
    if (err) {
        console.error('Database connection failed:', err);
    } else {
        console.log('Connected to MySQL database');
    }
});

// Groq API Setup
const groqApiKey = process.env.GROQ_API_KEY;
console.log("Loaded Groq API Key:", groqApiKey ? groqApiKey.substring(0, 10) + "..." : "None (Get one free at https://console.groq.com)");
const groq = groqApiKey ? new Groq({ apiKey: groqApiKey }) : null;

// Routes

// 1. Root / Frames
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'public', 'kiit_frames.html'));
});

// 2. Admin Login
app.post('/admin_login', (req, res) => {
    const { admin_username, admin_password } = req.body;
    const sql = "SELECT * FROM admin_info WHERE username=? AND password=?";
    db.execute(sql, [admin_username, admin_password], (err, results) => {
        if (err) throw err;
        if (results.length > 0) {
            req.session.admin_logged_in = true;
            res.redirect('/admin_dashboard');
        } else {
            res.render('admin_login', { error: 'Invalid credentials.' });
        }
    });
});

app.get('/admin_dashboard', (req, res) => {
    if (!req.session.admin_logged_in) return res.redirect('/adminpass.html');
    res.render('admin_dashboard');
});

// 3. Add Student
app.get('/add_student', (req, res) => {
    if (!req.session.admin_logged_in) return res.redirect('/adminpass.html');
    res.render('add_student', { message: null, error: null });
});

app.post('/add_student', (req, res) => {
    if (!req.session.admin_logged_in) return res.redirect('/adminpass.html');

    const { name, address, mobile, dob, roll, gender, branch, semester, cgpa } = req.body;

    // Check duplicate mobile
    const checkSql = "SELECT roll FROM student_details WHERE mobile = ?";
    db.execute(checkSql, [mobile], (err, results) => {
        if (err) {
            return res.render('add_student', { message: null, error: 'Database error: ' + err.message });
        }
        if (results.length > 0) {
            return res.render('add_student', { message: null, error: 'Mobile number already exists.' });
        }

        const insertSql = "INSERT INTO student_details (roll, name, address, mobile, dob, gender, branch, semester, cgpa) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        db.execute(insertSql, [roll, name, address, mobile, dob, gender, branch, semester, cgpa], (err, result) => {
            if (err) {
                if (err.code === 'ER_DUP_ENTRY') {
                    return res.render('add_student', { message: null, error: 'A student with this roll number already exists.' });
                }
                return res.render('add_student', { message: null, error: 'Error: ' + err.message });
            }
            res.render('add_student', { message: 'Student added successfully!', error: null });
        });
    });
});

// 4. Display Students
app.get('/display_students', (req, res) => {
    if (!req.session.admin_logged_in) return res.redirect('/adminpass.html');
    const sql = "SELECT * FROM student_details";
    db.query(sql, (err, results) => {
        if (err) throw err;
        res.render('display_students', { students: results });
    });
});

// 5. Delete Student
app.get('/delete_student', (req, res) => {
    if (!req.session.admin_logged_in) return res.redirect('/adminpass.html');
    res.render('delete_student', { message: null, error: null });
});

app.post('/delete_student', (req, res) => {
    if (!req.session.admin_logged_in) return res.redirect('/adminpass.html');
    const { roll } = req.body;
    const sql = "DELETE FROM student_details WHERE roll = ?";
    db.execute(sql, [roll], (err, result) => {
        if (err) {
            return res.render('delete_student', { message: null, error: 'Error: ' + err.message });
        }
        res.render('delete_student', { message: 'Student deleted successfully!', error: null });
    });
});

// 6. Modify Student
app.get('/modify_student', (req, res) => {
    if (!req.session.admin_logged_in) return res.redirect('/adminpass.html');
    res.render('modify_student', { student: null, message: null, error: null, searchRoll: '' });
});

app.get('/search_student', (req, res) => {
    res.sendFile(path.join(__dirname, 'public', 'search_student_page.html'));
});

app.post('/search_student', (req, res) => {
    const { search_roll } = req.body;
    if (!search_roll) {
        return res.render('search_student', { error: 'Please enter a roll number to search.', student: null });
    }
    const sql = "SELECT * FROM student_details WHERE roll = ?";
    db.execute(sql, [search_roll], (err, results) => {
        if (err) {
            return res.render('search_student', { error: 'Database error: ' + err.message, student: null });
        }
        if (results.length > 0) {
            res.render('search_student', { student: results[0], error: null });
        } else {
            res.render('search_student', { error: 'No student found with roll number: ' + search_roll, student: null });
        }
    });

});

app.post('/modify_student', (req, res) => {
    if (!req.session.admin_logged_in) return res.redirect('/adminpass.html');

    if (req.body.search) {
        const { roll } = req.body;
        const sql = "SELECT * FROM student_details WHERE roll = ?";
        db.execute(sql, [roll], (err, results) => {
            if (err) throw err;
            if (results.length > 0) {
                res.render('modify_student', { student: results[0], message: null, error: null, searchRoll: roll });
            } else {
                res.render('modify_student', { student: null, message: null, error: 'Student not found.', searchRoll: roll });
            }
        });
    } else if (req.body.update) {
        const { roll, name, address, mobile, dob, gender, branch, semester, cgpa } = req.body;

        // Check duplicate mobile
        const checkMobile = "SELECT roll FROM student_details WHERE mobile = ? AND roll != ?";
        db.execute(checkMobile, [mobile, roll], (err, results) => {
            if (err) throw err;
            if (results.length > 0) {
                const studentData = req.body;
                return res.render('modify_student', { student: studentData, message: null, error: 'Mobile number already exists for another student.', searchRoll: roll });
            }

            const updateSql = "UPDATE student_details SET name=?, address=?, mobile=?, dob=?, gender=?, branch=?, semester=?, cgpa=? WHERE roll=?";
            db.execute(updateSql, [name, address, mobile, dob, gender, branch, semester, cgpa, roll], (err, result) => {
                if (err) {
                    return res.render('modify_student', { student: req.body, message: null, error: 'Error: ' + err.message, searchRoll: roll });
                }
                const sql = "SELECT * FROM student_details WHERE roll = ?";
                db.execute(sql, [roll], (err, results) => {
                    res.render('modify_student', { student: results[0], message: 'Student details updated successfully!', error: null, searchRoll: roll });
                });
            });
        });
    }
});

// 7. Logout
app.get('/logout', (req, res) => {
    req.session.destroy();
    res.redirect('/adminpass.html');
});

// 8. API for Statistics (Chart.js)
app.get('/api/stats', (req, res) => {
    if (!req.session.admin_logged_in) return res.status(401).json({ error: 'Unauthorized' });

    const branchSql = "SELECT branch, COUNT(*) as count FROM student_details GROUP BY branch";
    const semCgpaSql = "SELECT semester, AVG(cgpa) as avg_cgpa FROM student_details GROUP BY semester";
    const genderSql = "SELECT gender, COUNT(*) as count FROM student_details GROUP BY gender";

    db.query(branchSql, (err, branchRes) => {
        if (err) return res.status(500).json({ error: err.message });
        db.query(semCgpaSql, (err, semRes) => {
            if (err) return res.status(500).json({ error: err.message });
            db.query(genderSql, (err, genderRes) => {
                if (err) return res.status(500).json({ error: err.message });
                res.json({
                    branches: branchRes,
                    semesters: semRes,
                    genders: genderRes
                });
            });
        });
    });
});

// 9. AI Chat API
app.get('/ai_chat', (req, res) => {
    if (!req.session.admin_logged_in) return res.redirect('/adminpass.html');
    res.render('ai_chat');
});

app.post('/api/chat', async (req, res) => {
    if (!req.session.admin_logged_in) return res.status(401).json({ error: 'Unauthorized' });

    if (!groq) {
        return res.status(500).json({ error: "Groq API Key not configured. Add GROQ_API_KEY to your .env file." });
    }

    const userPrompt = req.body.prompt;
    if (!userPrompt) return res.status(400).json({ error: 'Prompt required' });

    const schemaDescription = `
    Table: student_details
    Columns:
    - roll (varchar, primary key)
    - name (varchar)
    - address (varchar)
    - mobile (varchar)
    - dob (date)
    - gender (enum: Male, Female, Other)
    - branch (varchar)
    - semester (int)
    - cgpa (decimal)
    `;

    try {
        // Step 1: Generate SQL using Groq (Llama model)
        const sqlCompletion = await groq.chat.completions.create({
            messages: [
                {
                    role: "system",
                    content: `You are an expert SQL Assistant. Database Schema: ${schemaDescription}. 
                    Generate a valid MySQL query based on the user's question. 
                    Return ONLY the SQL query without any explanation or markdown formatting.`
                },
                {
                    role: "user",
                    content: userPrompt
                }
            ],
            model: "llama-3.3-70b-versatile", // Free tier model with great performance
        });

        let sqlQuery = sqlCompletion.choices[0]?.message?.content?.trim() || "";
        sqlQuery = sqlQuery.replace(/```sql/g, '').replace(/```/g, '').trim();

        console.log("Generated SQL:", sqlQuery);

        // Security: Ensure query is a SELECT statement and doesn't modify data
        const forbiddenKeywords = /INSERT|UPDATE|DELETE|DROP|ALTER|TRUNCATE|CREATE|GRANT|REVOKE|REPLACE/i;
        if (!sqlQuery.toUpperCase().startsWith('SELECT') || forbiddenKeywords.test(sqlQuery)) {
            console.warn("Blocked potentially unsafe query:", sqlQuery);
            return res.json({ answer: "I cannot execute this query as it might modify the database. I am allowed to READ data only.", sql: sqlQuery });
        }

        // Step 2: Execute SQL
        db.query(sqlQuery, async (err, dbResults) => {
            if (err) {
                console.error("SQL Error:", err);
                return res.json({ answer: "I encountered an error executing the query: " + err.message, sql: sqlQuery });
            }

            // Step 3: Summarize results using Groq
            const resultString = JSON.stringify(dbResults);
            const summaryCompletion = await groq.chat.completions.create({
                messages: [
                    {
                        role: "system",
                        content: "You are a helpful data analyst. Provide a natural language answer based on the database results. Format nicely using HTML if needed (lists, paragraphs)."
                    },
                    {
                        role: "user",
                        content: `User Question: "${userPrompt}"\nSQL Executed: "${sqlQuery}"\nDatabase Results: ${resultString}\n\nProvide a clear, natural language answer.`
                    }
                ],
                model: "llama-3.3-70b-versatile",
            });

            const finalAnswer = summaryCompletion.choices[0]?.message?.content || "No response generated.";
            res.json({ answer: finalAnswer, sql: sqlQuery });
        });

    } catch (error) {
        console.error("AI Error:", error);

        const errorMsg = error.message || "";

        if (errorMsg.includes('429') || errorMsg.includes('rate')) {
            res.status(429).json({ error: "⚠️ AI Rate Limit. Please wait a few seconds and try again." });
        } else {
            res.status(500).json({ error: "AI Error: " + errorMsg });
        }
    }
});

app.listen(PORT, () => {
    console.log(`Server running at http://localhost:${PORT}`);
});
