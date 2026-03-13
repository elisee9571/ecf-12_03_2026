const select = document.querySelector('select[name="status"]');

select.addEventListener("change", (e) => {
    const form = e.target.parentNode;
    form.submit();
});
