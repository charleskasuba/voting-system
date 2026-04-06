<template>
    <div class="elections-page">
        <h1>Active Elections</h1>
        <div class="elections-grid">
            <div v-for="election in elections" :key="election.id" class="election-card">
                <div class="election-header">
                    <span class="status" :class="election.status">{{ election.status }}</span>
                    <span class="dates">{{ formatDate(election.start_date) }} - {{ formatDate(election.end_date) }}</span>
                </div>
                <h2>{{ election.title }}</h2>
                <p>{{ election.description }}</p>
                <div class="election-actions">
                    <router-link :to="'/election/' + election.id" class="btn-view">View</router-link>
                    <router-link :to="'/results/' + election.id" class="btn-results">Results</router-link>
                </div>
            </div>
        </div>
        <p v-if="elections.length === 0" class="no-data">No elections available</p>
    </div>
</template>

<script>
export default {
    data() { return { elections: [] }; },
    mounted() { this.fetchElections(); },
    methods: {
        async fetchElections() {
            try {
                const response = await fetch('http://localhost:8000/api/elections');
                this.elections = await response.json();
            } catch (e) { console.error('Error fetching elections'); }
        },
        formatDate(date) { return new Date(date).toLocaleDateString(); }
    }
};
</script>

<style scoped>
.elections-page h1 { margin-bottom: 2rem; color: #333; }
.elections-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; }
.election-card { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
.election-header { display: flex; justify-content: space-between; margin-bottom: 1rem; }
.status { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
.status.active { background: #e8f5e9; color: #2e7d32; }
.status.upcoming { background: #e3f2fd; color: #1565c0; }
.status.draft { background: #fff3e0; color: #ef6c00; }
.dates { color: #666; font-size: 0.9rem; }
.election-card h2 { color: #1e3c72; margin-bottom: 0.5rem; }
.election-card p { color: #666; margin-bottom: 1.5rem; }
.election-actions { display: flex; gap: 1rem; }
.btn-view, .btn-results { padding: 0.8rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: bold; }
.btn-view { background: #1e3c72; color: white; }
.btn-results { background: #f0f0f0; color: #333; }
.no-data { text-align: center; color: #666; margin-top: 2rem; }
</style>
