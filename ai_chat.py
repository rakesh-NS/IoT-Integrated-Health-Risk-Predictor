from flask import Flask, request, jsonify
import random
import sqlite3  # You can replace with MySQL if you want

app = Flask(__name__)

# --- Helper: Fetch latest readings ---
def get_latest_readings(patient_id):
    try:
        conn = sqlite3.connect('healthcare.db')
        cursor = conn.cursor()
        cursor.execute("SELECT temperature, heart_rate, oxygen_level FROM readings WHERE patient_id=? ORDER BY created_at DESC LIMIT 1", (patient_id,))
        data = cursor.fetchone()
        conn.close()

        if data:
            temperature, heart_rate, oxygen_level = data
        else:
            temperature, heart_rate, oxygen_level = 98.6, 80, 98
        return temperature, heart_rate, oxygen_level
    except Exception as e:
        print("DB Error:", e)
        return 98.6, 80, 98


# --- Helper: Determine health condition ---
def get_health_status(temp, heart, oxygen):
    high = 0
    if temp > 99.5: high += 1
    if heart > 100: high += 1
    if oxygen < 95: high += 1

    if high >= 2: return "moderate"
    elif high == 1: return "mild"
    else: return "normal"


# --- Dynamic responses ---
def generate_reply(message, status, temp, heart, oxygen):
    message = message.lower()

    greetings = ["hello", "hi", "hey", "namaste", "good morning"]
    if any(word in message for word in greetings):
        return random.choice([
            "👋 Hello! I’m your AI Health Assistant. How are you feeling today?",
            "Hey there! 😊 How are you doing today?",
            "Namaste 🙏, how are you feeling right now?"
        ])

    if "not feeling" in message or "sick" in message or "bad" in message:
        if status == "moderate":
            return "⚠️ Seems like you’re not feeling well. I recommend taking rest, drinking fluids, and consulting a doctor if it persists."
        else:
            return "💬 Sorry to hear that. Let's check your vitals and get you some tips to feel better."

    if "diet" in message or "food" in message:
        diets = [
            "🥗 Eat light meals: fruits, veggies, and whole grains. Avoid junk food.",
            "🍎 Morning: oatmeal or eggs | Lunch: dal-rice & salad | Dinner: soup or khichdi.",
            "🍌 Include bananas, leafy greens, and water-rich foods for energy."
        ]
        return random.choice(diets) + f"\n\nYour health looks *{status}* right now."

    if "exercise" in message or "workout" in message:
        workouts = [
            "🏃 Go for a 20-minute walk and stretch. Avoid heavy workouts if tired.",
            "🧘 Try light yoga or breathing exercises to stay relaxed.",
            "🚶‍♂️ A short walk after meals helps digestion and blood flow."
        ]
        return random.choice(workouts)

    if "temperature" in message or "fever" in message:
        return f"🌡️ Your last recorded temperature is {temp}°F.\n" + (
            "It looks fine — stay hydrated and rest!" if status == "normal" else "That’s a bit high, keep monitoring it and take rest."
        )

    if "oxygen" in message:
        return f"💨 Your oxygen level is {oxygen}%.\n" + (
            "Perfect! Keep breathing exercises going. 🌿" if oxygen >= 95 else "Slightly low — take deep breaths and stay calm."
        )

    if "heart" in message or "pulse" in message:
        return f"❤️ Your heart rate is {heart} bpm.\n" + (
            "Normal range. Keep up your good routine!" if heart <= 100 else "A bit high — take rest and avoid stress."
        )

    if "update" in message or "status" in message or "health" in message:
        if status == "normal":
            return f"✅ You’re doing great! Vitals are stable: Temp {temp}°F, Heart {heart} bpm, Oxygen {oxygen}%."
        elif status == "mild":
            return f"⚠️ Slight signs of stress or fatigue. Take rest, drink water, and eat light. Vitals: Temp {temp}°F, Heart {heart} bpm."
        else:
            return f"🚨 Health alert! Please rest and consult your doctor soon. Temp {temp}°F, Heart {heart} bpm, Oxygen {oxygen}%."

    # Default fallback
    tips = [
        "💡 Stay hydrated and sleep well tonight.",
        "🌿 Breathing deeply for 2 minutes can reduce stress.",
        "🍊 Include vitamin C foods to stay strong.",
        "☀️ Spend some time outdoors for sunlight and mood boost."
    ]
    return random.choice(tips)


# --- Flask API route ---
@app.route("/ai_chat", methods=["POST"])
def ai_chat():
    data = request.get_json()
    patient_id = data.get("patient_id", 1)  # demo patient
    user_message = data.get("message", "")

    temp, heart, oxygen = get_latest_readings(patient_id)
    status = get_health_status(temp, heart, oxygen)
    reply = generate_reply(user_message, status, temp, heart, oxygen)

    return jsonify({"reply": reply})


if __name__ == "__main__":
    app.run(debug=True)
