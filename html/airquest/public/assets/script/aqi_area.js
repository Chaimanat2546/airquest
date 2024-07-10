// รอให้ DOM โหลดเสร็จก่อนที่จะทำงานกับ elements
document.addEventListener('DOMContentLoaded', function() {
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');

    const latitude = latitudeInput.value;
    const longitude = longitudeInput.value;

    if (latitude && longitude) {
        fetchAQI(latitude, longitude);
    }
});

async function fetchAQI(lat, lon) {
    const apiKey = '01be866b-7d40-4116-835b-14b7c9ff9812'; // แทนที่ด้วย API key ของคุณ
    const url = `https://api.airvisual.com/v2/nearest_city?lat=${lat}&lon=${lon}&key=${apiKey}`;

    try {
        const response = await fetch(url);

        if (!response.ok) {
            if (response.status === 500) {
                throw new Error('เซิร์ฟเวอร์ของ API มีปัญหา (500 Internal Server Error) กรุณาลองใหม่ภายหลัง');
            } else if (response.status === 403) {
                throw new Error('API key ไม่ถูกต้องหรือถูกระงับการใช้งาน (403 Forbidden)');
            } else if (response.status === 429) {
                throw new Error('คุณใช้งาน API เกินขีดจำกัดที่กำหนด (429 Too Many Requests) กรุณารอสักครู่แล้วลองใหม่');
            } else {
                throw new Error(`เกิดข้อผิดพลาด: ${response.status} ${response.statusText}`);
            }
        }

        const result = await response.json();

        if (result.status === 'success') {
            const aqi = result.data.current.pollution.aqius;
            const city = result.data.city;
            const country = result.data.country;
            const weather = result.data.current.weather.ic;
            const weatherIcon = getWeatherIcon(weather);
            const weatherDescription = getWeatherDescription(weather);
            const temporature = result.data.current.weather.tp;
            const wind = result.data.current.weather.ws;

            document.getElementById('weather-icon').textContent = `${weatherIcon}`;
            document.getElementById('tp').textContent = `${temporature} °C`;
            document.getElementById('ws').textContent = `${wind} m/s`;
            document.getElementById('location').textContent = `${city} , ${country}`;
            document.getElementById('aqi-value').textContent = aqi;

            const recommendation = getRecommendation(aqi);
            document.querySelector('.recommendation').innerHTML = recommendation;

            const aqiLevel = getAqiLevel(aqi);
            document.querySelector('.aqi-level').textContent = `${aqiLevel} และ ${weatherDescription}`;
        } else if (result.status === 'fail') {
            throw new Error(result.data.message || 'ไม่สามารถดึงข้อมูลได้ เนื่องจาก API ส่งสถานะ fail');
        } else {
            throw new Error('เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ');
        }
    } catch (error) {
        console.error('Error in fetchAQI:', error);
        document.getElementById('aqi-display').innerHTML = `<p style="color: red;">ข้อผิดพลาด: ${error.message}</p>`;

        throw error;
    }
}

function getAqiLevel(aqiValue) {
    let level;
    if (aqiValue <= 50) {
        level = 'คุณภาพอากาศ : ดี ';
    } else if (aqiValue <= 100) {
        level = 'คุณภาพอากาศ : ปานกลาง ';
    } else if (aqiValue <= 200) {
        level = 'คุณภาพอากาศ : ค่อนข้างแย่ ';
    } else {
        level = 'คุณภาพอากาศ : แย่ ';
    }

    return level;
}

function getRecommendation(aqiValue) {
    let recommendation;

    if (aqiValue <= 50) {
        recommendation = '<p>😊 คุณภาพอากาศดี ไม่จำเป็นต้องสวมหน้ากาก</p><p>🏃‍♂️ ส่งเสริมกิจกรรมกลางแจ้งให้มากขึ้น</p>';
    } else if (aqiValue <= 100) {
        recommendation = '<p>😕 คุณภาพอากาศก็ดี แต่แนะนำให้สวมหน้ากากอนามัย</p><p>🏡 ปิดประตูและหน้าต่างไว้เพื่อลดการไหลของอากาศที่ปนเปื้อน</p>';
    } else if (aqiValue <= 200) {
        recommendation = '<p>😷 คุณภาพอากาศไม่ดีต่อสุขภาพ สวมหน้ากากอนามัยและหลีกเลี่ยงกิจกรรมกลางแจ้ง</p><p>🏡 ปิดประตูและหน้าต่างและใช้เครื่องฟอกอากาศหากเป็นไปได้</p>';
    } else {
        recommendation = '<p>😨 คุณภาพอากาศเป็นอันตราย หลีกเลี่ยงการออกไปข้างนอกและอยู่ในบ้าน</p><p>🚫 ปิดประตูและหน้าต่างทั้งหมด และใช้เครื่องฟอกอากาศหากเป็นไปได้</p>';
    }

    return recommendation;
}

function getWeatherIcon(weatherCode) {
    const weatherIcons = {
        '01d': '☀️', // แดดจัด (กลางวัน)
        '01n': '🌙', // ท้องฟ้าแจ่มใส (กลางคืน)
        '02d': '⛅', // เมฆบางส่วน (กลางวัน)
        '02n': '☁️', // เมฆบางส่วน (กลางคืน)
        '03d': '☁️', // เมฆเป็นส่วนมาก (กลางวัน)
        '03n': '☁️', // เมฆเป็นส่วนมาก (กลางคืน)
        '04d': '☁️', // มีเมฆมาก (กลางวัน)
        '04n': '☁️', // มีเมฆมาก (กลางคืน)
        '09d': '🌧️', // ฝนตกเล็กน้อย (กลางวัน)
        '09n': '🌧️', // ฝนตกเล็กน้อย (กลางคืน)
        '10d': '🌦️', // ฝนตก (กลางวัน)
        '10n': '🌧️', // ฝนตก (กลางคืน)
        '11d': '⛈️', // ฝนฟ้าคะนอง (กลางวัน)
        '11n': '⛈️', // ฝนฟ้าคะนอง (กลางคืน)
        '13d': '❄️', // หิมะ (กลางวัน)
        '13n': '❄️', // หิมะ (กลางคืน)
        '50d': '🌫️', // หมอก (กลางวัน)
        '50n': '🌫️', // หมอก (กลางคืน)
    };

    return weatherIcons[weatherCode] || '❓'; // ถ้าไม่มีไอคอนที่ตรงกัน ให้แสดงเครื่องหมายคำถาม
}

function getWeatherDescription(weatherCode) {
    const weatherDescriptions = {
        '01d': ' แดดจัด',
        '01n': ' ท้องฟ้าแจ่มใส',
        '02d': ' เมฆบางส่วน',
        '02n': ' เมฆบางส่วน',
        '03d': ' เมฆเป็นส่วนมาก',
        '03n': ' เมฆเป็นส่วนมาก',
        '04d': ' มีเมฆมาก',
        '04n': ' มีเมฆมาก',
        '09d': ' ฝนตกเล็กน้อย',
        '09n': ' ฝนตกเล็กน้อย',
        '10d': ' ฝนตก',
        '10n': ' ฝนตก',
        '11d': ' ฝนฟ้าคะนอง',
        '11n': ' ฝนฟ้าคะนอง',
        '13d': ' หิมะ',
        '13n': ' หิมะ',
        '50d': ' หมอก',
        '50n': ' หมอก',
    };

    return weatherDescriptions[weatherCode] || 'ไม่ทราบสภาพอากาศ';
}
