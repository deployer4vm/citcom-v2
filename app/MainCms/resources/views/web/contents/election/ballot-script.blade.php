<script>
    document.querySelectorAll('[data-election-ballot]').forEach(function(ballot) {
        const selection = ballot.querySelector('[data-election-selection]');
        const confirmation = ballot.elements.namedItem('confirmed');
        const button = ballot.querySelector('[data-election-submit]');
        const candidates = Array.from(ballot.elements).filter(input => input.name === 'post_id');

        function updateSelection() {
            const candidate = candidates.find(input => input.checked);
            selection.textContent = candidate ? @json(__('election.your_choice')) + ' ' + candidate.dataset
                .candidateName : @json(__('election.select_hint'));
            confirmation.checked = false;
        }
        candidates.forEach(function(input) {
            input.addEventListener('change', updateSelection);
        });
        updateSelection();
        ballot.addEventListener('submit', function() {
            button.disabled = true;
            button.querySelector('span').textContent = @json(__('election.submitting'));
        });
        window.addEventListener('pageshow', function() {
            button.disabled = false;
            button.querySelector('span').textContent = @json(__('election.submit'));
        });
    });
</script>
