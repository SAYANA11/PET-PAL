$(document).ready(function() {
    // Values from your database or backend
    const selectedRegion = $('#region-text').val();
    const selectedProvince = $('#province-text').val();
    const selectedCity = $('#city-text').val();
    const selectedBarangay = $('#barangay-text').val();

    // Load Regions
    const urlRegion = 'ph-json/region.json';
    $.getJSON(urlRegion, function(data) {
        let dropdown = $('#region');
        dropdown.empty();
        dropdown.append('<option selected="true" disabled>Choose Region</option>');

        $.each(data, function(key, entry) {
            dropdown.append($('<option></option>').attr('value', entry.region_code).text(entry.region_name));
        });

        $('#region').val(selectedRegion).change(); // Set and trigger province loading
    });

    // Load Provinces based on selected region
    $('#region').on('change', function() {
        const region_code = $(this).val();
        const urlProvince = 'ph-json/province.json';

        $.getJSON(urlProvince, function(data) {
            let dropdown = $('#province');
            dropdown.empty();
            dropdown.append('<option selected="true" disabled>Choose Province</option>');

            const result = data.filter(function(value) {
                return value.region_code == region_code;
            });

            $.each(result, function(key, entry) {
                dropdown.append($('<option></option>').attr('value', entry.province_code).text(entry.province_name));
            });

            $('#province').val(selectedProvince).change(); // Auto-select province
        });
    });

    // Load Cities based on selected province
    $('#province').on('change', function() {
        const province_code = $(this).val();
        const urlCity = 'ph-json/city.json';

        $.getJSON(urlCity, function(data) {
            let dropdown = $('#city');
            dropdown.empty();
            dropdown.append('<option selected="true" disabled>Choose City/Municipality</option>');

            const result = data.filter(function(value) {
                return value.province_code == province_code;
            });

            $.each(result, function(key, entry) {
                dropdown.append($('<option></option>').attr('value', entry.city_code).text(entry.city_name));
            });

            $('#city').val(selectedCity).change(); // Auto-select city
        });
    });

    // Load Barangays based on selected city
    $('#city').on('change', function() {
        const city_code = $(this).val();
        const urlBarangay = 'ph-json/barangay.json';

        $.getJSON(urlBarangay, function(data) {
            let dropdown = $('#barangay');
            dropdown.empty();
            dropdown.append('<option selected="true" disabled>Choose Barangay</option>');

            const result = data.filter(function(value) {
                return value.city_code == city_code;
            });

            $.each(result, function(key, entry) {
                dropdown.append($('<option></option>').attr('value', entry.brgy_code).text(entry.brgy_name));
            });

            $('#barangay').val(selectedBarangay); // Auto-select barangay
        });
    });
});
