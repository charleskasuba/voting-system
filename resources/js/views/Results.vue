<template>
    <div class="results-page">
        <h1>📊 Election Results</h1>
        <div v-if="results" class="results-content">
            <div class="election-summary">
                <h2>{{ results.title }}</h2>
                <p>Total Votes: {{ totalVotes }}</p>
            </div>
            <div v-for="position in results.positions" :key="position.id" class="position-results">
                <h3>{{ position.name }}</h3>
                <div class="candidates-results">
                    <div v-for="candidate in position.candidates" :key="candidate.id" class="candidate-result">
                        <div class="candidate-name">{{ candidate.user?.name }}</div>
                        <div class="vote-bar">
                            <div class="vote-fill" :style="{ width: getPercentage(candidate.votes_count) + '%' }"></div>
                        </div>
                        <div class="vote-count">{{ candidate.votes_count }} votes ({{ getPercentage(candidate.votes_count) }}%)</div>
                    </div>
                </div>
            </div>
        </div>
        <p v-else>Loading results...</p>
    </div>
</template>

<script>
export default {
    data() {
        return { results: null, totalVotes: 0 };
    },
    mounted() {
        this.fetchResults();
    },
    methods: {
        async fetchResults() {
            const id = this.$route.params.id;
            const response = await fetch(`http://localhost:8000/api/elections/${id}/results`);
            this.results = await response.json();
            
            this.totalVotes = this.results.positions.reduce((sum, pos) => {
                return sum + pos.candidates.reduce((s, c) => s + c.votes_count, 0);
            }, 0);
        },
        getPercentage(votes) {
            if (this.totalVotes === 0) return 0;
            return ((votes / this.totalVotes) * 100).toFixed(1);
        }
    }
};
</script>

<style scoped>
.results-page { max-width: 900px; margin: 0 auto; }
.results-page h1 { color: #1e3c72; margin-bottom: 2rem; }
.election-summary { background: white; padding: 2rem; border-radius: 15px; margin-bottom: 2rem; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
.election-summary h2 { color: #1e3c72; margin-bottom: 0.5rem; }
.election-summary p { color: #666; }
.position-results { background: white; padding: 1.5rem; border-radius: 15px; margin-bottom: 1.5rem; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
.position-results h3 { color: #1e3c72; margin-bottom: 1rem; }
.candidate-result { margin-bottom: 1rem; }
.candidate-name { font-weight: 600; color: #333; margin-bottom: 0.3rem; }
.vote-bar { height: 30px; background: #e0e0e0; border-radius: 15px; overflow: hidden; margin-bottom: 0.3rem; }
.vote-fill { height: 100%; background: linear-gradient(90deg, #1e3c72, #2a5298); border-radius: 15px; transition: width 0.5s ease; }
.vote-count { color: #666; font-size: 0.9rem; }
</style>
