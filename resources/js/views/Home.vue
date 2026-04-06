<template>
    <div class="home">
        <div class="hero">
            <h1>🗳️ Secure Voting System</h1>
            <p>Transparent, secure, and verifiable elections</p>
            <router-link to="/elections" class="btn-primary">View Elections</router-link>
        </div>
        <div class="features">
            <div class="feature-card">
                <div class="icon">🔐</div>
                <h3>Secure Authentication</h3>
                <p>Voter verification with national ID support</p>
            </div>
            <div class="feature-card">
                <div class="icon">📊</div>
                <h3>Real-time Results</h3>
                <p>Live vote counting and percentage display</p>
            </div>
            <div class="feature-card">
                <div class="icon">✅</div>
                <h3>One Vote Per Person</h3>
                <p>Prevent duplicate voting with IP tracking</p>
            </div>
            <div class="feature-card">
                <div class="icon">🌐</div>
                <h3>Accessible Anywhere</h3>
                <p>Web-based voting from any device</p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.home { text-align: center; }
.hero {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: white;
    padding: 4rem 2rem;
    border-radius: 20px;
    margin-bottom: 3rem;
}
.hero h1 { font-size: 3rem; margin-bottom: 1rem; }
.hero p { font-size: 1.2rem; margin-bottom: 2rem; }
.btn-primary {
    background: white;
    color: #1e3c72;
    padding: 1rem 2rem;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
}
.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}
.feature-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
.feature-card .icon { font-size: 3rem; margin-bottom: 1rem; }
.feature-card h3 { color: #1e3c72; margin-bottom: 0.5rem; }
.feature-card p { color: #666; }
</style>
