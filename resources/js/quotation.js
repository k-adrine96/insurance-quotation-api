import axios from 'axios';

const form = document.getElementById('quotation-form');

if (form) {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(form);
        
        const selectedAges = Array.from(
            form.querySelector('[name="age"]').selectedOptions
        ).map(option => option.value);
        
        const payload = {
            age: selectedAges.join(','),
            currency_id: formData.get('currency_id'),
            start_date: formData.get('start_date'),
            end_date: formData.get('end_date'),
        };
        
        try {
            const response = await axios.post('/api/quotation', payload, {
                headers: {
                    Authorization: 'Bearer demo-token'
                }
            });

            const data = response.data;
            document.getElementById('total').textContent = data.total;
            document.getElementById('currency').textContent = data.currency_id;
            document.getElementById('quotation_id').textContent = data.quotation_id;

        } catch (error) {
            document.getElementById('total').textContent =
                error.response?.data?.message || 'Error occurred';
        }
    });
}