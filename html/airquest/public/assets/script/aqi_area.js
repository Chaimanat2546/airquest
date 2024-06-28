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

            document.getElementById('location').textContent = `${city}, ${country}`;
            document.getElementById('aqi-value').textContent = aqi;

            const recommendation = getRecommendation(aqi);
            document.querySelector('.recommendation').innerHTML = recommendation;

            const aqiLevel = getAqiLevel(aqi);
            document.querySelector('.aqi-level').innerHTML = aqiLevel;

            const borderColor = getBorderColor(aqi);
            document.querySelector('.aqi').style.borderColor = borderColor;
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
        level = '<p>คุณภาพ - ดี</p>';
    } else if (aqiValue <= 100) {
        level = '<p>คุณภาพ - ปานกลาง</p>';
    } else if (aqiValue <= 200) {
        level = '<p>คุณภาพ - ค่อนข้างแย่</p>';
    } else {
        level = '<p>คุณภาพ - แย่</p>';
    }

    return level;
}
function getRecommendation(aqiValue) {
    let recommendation;

    if (aqiValue <= 50) {
        recommendation = '<p>😊 คุณภาพอากาศก็ดี ไม่จำเป็นต้องสวมหน้ากาก</p><br><p>🏃‍♂️ ส่งเสริมกิจกรรมกลางแจ้งให้มากขึ้น</p>';
    } else if (aqiValue <= 100) {
        recommendation = '<p>😕 ก็ดีนะ แต่แนะนำให้สวมหน้ากากอนามัย</p><br><p>🏡 ปิดประตูและหน้าต่างไว้เพื่อลดการไหลของอากาศที่ปนเปื้อน</p>';
    } else if (aqiValue <= 200) {
        recommendation = '<p>😷 คุณภาพอากาศไม่ดีต่อสุขภาพ สวมหน้ากากอนามัยและหลีกเลี่ยงกิจกรรมกลางแจ้ง</p><br><p>🏡 ปิดประตูและหน้าต่างและใช้เครื่องฟอกอากาศหากเป็นไปได้</p>';
    } else {
        recommendation = '<p>😨 คุณภาพอากาศเป็นอันตราย หลีกเลี่ยงการออกไปข้างนอกและอยู่ในบ้าน</p><br><p>🚫 ปิดประตูและหน้าต่างทั้งหมด และใช้เครื่องฟอกอากาศหากเป็นไปได้</p>';
    }

    return recommendation;
}

function getBorderColor(aqiValue) {
    if (aqiValue <= 50) {
        return '#2ecc71'; // สีเขียว (Good)
    } else if (aqiValue <= 100) {
        return '#f1c40f'; // สีเหลือง (Moderate)
    } else if (aqiValue <= 150) {
        return '#e67e22'; // สีส้ม (Unhealthy for Sensitive Groups)
    } else if (aqiValue <= 200) {
        return '#e74c3c'; // สีแดง (Unhealthy)
    } else {
        return '#8e44ad'; // สีม่วง (Very Unhealthy)
    }
}
