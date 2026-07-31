<script>
let psgcData = { regions: null, provinces: null, cities: null, barangays: null };

async function loadPSGC(type) {
    if (!psgcData[type]) {
        try {
            const res = await fetch(`/psgc/${type}.json`);
            psgcData[type] = await res.json();
        } catch (e) {
            console.error('Failed to load PSGC data for', type, e);
            return [];
        }
    }
    return psgcData[type];
}

document.addEventListener('DOMContentLoaded', async function() {
    const regionSelect = document.getElementById('regionSelect');
    const provinceSelect = document.getElementById('provinceSelect');
    const citySelect = document.getElementById('citySelect');
    const barangaySelect = document.getElementById('barangaySelect');
    
    const regName = document.getElementById('regionName');
    const provName = document.getElementById('provinceName');
    const cityName = document.getElementById('cityName');
    const brgyName = document.getElementById('barangayName');

    // Optional code hidden inputs (for FACED form)
    const regCode = document.getElementById('regionCode');
    const provCode = document.getElementById('provinceCode');
    const cityCode = document.getElementById('cityCode');
    const brgyCode = document.getElementById('barangayCode');

    if(!regionSelect) return;

    // Attach Event Listeners FIRST
    regionSelect.addEventListener('change', async function() {
        if(this.selectedIndex > 0) {
            regName.value = this.options[this.selectedIndex].dataset.plain || this.options[this.selectedIndex].text;
            if(regCode) regCode.value = this.value;
        }
        provinceSelect.innerHTML = '<option value="">Loading...</option>';
        provinceSelect.disabled = true;
        citySelect.innerHTML = '<option value="">Select Province First</option>';
        citySelect.disabled = true;
        barangaySelect.innerHTML = '<option value="">Select City First</option>';
        barangaySelect.disabled = true;

        if(!this.value) return;

        try {
            const allProvinces = await loadPSGC('provinces');
            const provinces = allProvinces.filter(p => p.regionCode === this.value);
            
            provinceSelect.innerHTML = '<option value="">Select Province</option>';
            let defaultProvCode = null;
            let existingProvCode = null;
            
            provinces.forEach(p => {
                provinceSelect.add(new Option(p.name, p.code));
                if (p.name.toLowerCase().includes('bohol')) defaultProvCode = p.code;
                if (provName.value && p.name.toLowerCase() === provName.value.toLowerCase()) existingProvCode = p.code;
            });
            provinceSelect.disabled = false;
            
            if (existingProvCode) {
                provinceSelect.value = existingProvCode;
                provinceSelect.dispatchEvent(new Event('change'));
            } else if (defaultProvCode && (!provName.value || provName.value === '' || provName.value === 'Bohol')) {
                provinceSelect.value = defaultProvCode;
                provName.value = 'Bohol';
                if(provCode) provCode.value = defaultProvCode;
                provinceSelect.dispatchEvent(new Event('change'));
            }
        } catch(e) {}
    });

    provinceSelect.addEventListener('change', async function() {
        if(this.selectedIndex > 0) {
            provName.value = this.options[this.selectedIndex].text;
            if(provCode) provCode.value = this.value;
        }
        citySelect.innerHTML = '<option value="">Loading...</option>';
        citySelect.disabled = true;
        barangaySelect.innerHTML = '<option value="">Select City First</option>';
        barangaySelect.disabled = true;

        if(!this.value) return;

        try {
            const allCities = await loadPSGC('cities');
            const cities = allCities.filter(c => c.provinceCode === this.value || (c.regionCode === document.getElementById('regionSelect').value && !c.provinceCode));
            
            citySelect.innerHTML = '<option value="">Select City/Municipality</option>';
            let defaultCityCode = null;
            let existingCityCode = null;
            
            cities.forEach(c => {
                citySelect.add(new Option(c.name, c.code));
                if (c.name.toLowerCase().includes('balilihan')) defaultCityCode = c.code;
                if (cityName.value && c.name.toLowerCase() === cityName.value.toLowerCase()) existingCityCode = c.code;
            });
            citySelect.disabled = false;
            
            if (existingCityCode) {
                citySelect.value = existingCityCode;
                citySelect.dispatchEvent(new Event('change'));
            } else if (defaultCityCode && (!cityName.value || cityName.value === '' || cityName.value === 'Balilihan')) {
                citySelect.value = defaultCityCode;
                cityName.value = 'Balilihan';
                if(cityCode) cityCode.value = defaultCityCode;
                citySelect.dispatchEvent(new Event('change'));
            }
        } catch(e) {}
    });

    citySelect.addEventListener('change', async function() {
        if(this.selectedIndex > 0) {
            cityName.value = this.options[this.selectedIndex].text;
            if(cityCode) cityCode.value = this.value;
        }
        barangaySelect.innerHTML = '<option value="">Loading...</option>';
        barangaySelect.disabled = true;

        const permBarangaySelect = document.getElementById('permBarangaySelect');
        if (permBarangaySelect) {
            permBarangaySelect.innerHTML = '<option value="">Loading...</option>';
            permBarangaySelect.disabled = true;
        }

        if(!this.value) {
            if (permBarangaySelect) {
                permBarangaySelect.innerHTML = '<option value="">Select City First</option>';
            }
            return;
        }

        try {
            const allBrgys = await loadPSGC('barangays');
            const brgys = allBrgys.filter(b => b.cityMunicipalityCode === this.value || b.cityCode === this.value || b.municipalityCode === this.value);
            
            barangaySelect.innerHTML = '<option value="">Select Barangay</option>';
            brgys.forEach(b => {
                let opt = new Option(b.name, b.code);
                barangaySelect.add(opt);
                if (brgyName.value && b.name.toUpperCase() === brgyName.value.toUpperCase()) {
                    barangaySelect.value = b.code;
                }
            });
            barangaySelect.disabled = false;

            if (permBarangaySelect) {
                permBarangaySelect.innerHTML = '<option value="">Select Barangay</option>';
                brgys.forEach(b => {
                    let opt = new Option(b.name, b.name);
                    permBarangaySelect.add(opt);
                });
                permBarangaySelect.disabled = false;
                
                const existingVal = permBarangaySelect.dataset.existing;
                if (existingVal) {
                    for (let opt of permBarangaySelect.options) {
                        if (opt.value.toUpperCase() === existingVal.toUpperCase()) {
                            permBarangaySelect.value = opt.value;
                            break;
                        }
                    }
                }
            }
        } catch(e) {}
    });

    barangaySelect.addEventListener('change', function() {
        if(this.selectedIndex > 0) {
            brgyName.value = this.options[this.selectedIndex].text;
            if(brgyCode) brgyCode.value = this.value;
        }
    });

    // NOW execute the initial fetch
    try {
        const regions = await loadPSGC('regions');
        regionSelect.innerHTML = '<option value="">Select Region</option>';
        let defaultRegionCode = null;
        let existingRegionCode = null;
        
        regions.forEach(r => {
            // Display "Region VII — Central Visayas" but store just the name
            let label = r.regionName && r.regionName !== r.name
                ? r.regionName + ' — ' + r.name
                : r.name;
            let opt = new Option(label, r.code);
            opt.dataset.plain = r.name; // store plain name for hidden input
            regionSelect.add(opt);
            if (r.name.toLowerCase().includes('central visayas') || r.name.includes('VII')) {
                defaultRegionCode = r.code;
            }
            if (regName.value && r.name.toLowerCase() === regName.value.toLowerCase()) {
                existingRegionCode = r.code;
            }
        });
        
        if (existingRegionCode) {
            regionSelect.value = existingRegionCode;
            regionSelect.dispatchEvent(new Event('change'));
        } else if (defaultRegionCode && (!regName.value || regName.value === '' || regName.value === 'Central Visayas')) {
            regionSelect.value = defaultRegionCode;
            regName.value = 'Central Visayas';
            if(regCode) regCode.value = defaultRegionCode;
            regionSelect.dispatchEvent(new Event('change'));
        }
    } catch(e) {
        regionSelect.innerHTML = '<option value="">Failed to load regions</option>';
    }
});
</script>
