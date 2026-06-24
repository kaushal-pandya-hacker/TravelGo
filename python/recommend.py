#!/usr/bin/env python3
# recommend.py - Recommendations engine for TravelGo

import sys
import json

def get_recommendations(budget, duration, weather):
    # Static list of seeded destinations matching our MySQL database for consistency
    destinations = [
        {
            "id": 1,
            "name": "Himalayan Retreat",
            "location": "Dholka, Ahmedabad",
            "description": "Experience the breathtaking beauty of snow-capped mountains, pristine hiking trails, and cozy mountain lodges in Himalayas.",
            "image": "himalayan.jpg",
            "weather": "Cold",
            "price": 45000.0,
            "duration": 7,
            "package_id": 1,
            "package_name": "Himalayan Mountain Adventure"
        },
        {
            "id": 2,
            "name": "Goa Beach Paradise",
            "location": "Dholka, Ahmedabad",
            "description": "Relax on golden sandy beaches, stay in beachfront resorts, and swim in clear tropical Arabian Sea waters.",
            "image": "goa.jpg",
            "weather": "Hot",
            "price": 35000.0,
            "duration": 5,
            "package_id": 2,
            "package_name": "Goa Beach Romantic Escape"
        },
        {
            "id": 3,
            "name": "Rajasthan Heritage",
            "location": "Dholka, Ahmedabad",
            "description": "Immerse yourself in royal history with magnificent palaces, beautiful havelis, and rich Rajasthani culture.",
            "image": "rajasthan.jpg",
            "weather": "Moderate",
            "price": 40000.0,
            "duration": 6,
            "package_id": 3,
            "package_name": "Rajasthan Heritage Palace Tour"
        },
        {
            "id": 4,
            "name": "Kerala Houseboat",
            "location": "Dholka, Ahmedabad",
            "description": "Explore stunning backwaters, relax on traditional houseboats, and view the majestic sunset in Kerala.",
            "image": "kerala.jpg",
            "weather": "Hot",
            "price": 38000.0,
            "duration": 5,
            "package_id": 4,
            "package_name": "Kerala Houseboat Expedition"
        },
        {
            "id": 5,
            "name": "Taj Mahal Tour",
            "location": "Dholka, Ahmedabad",
            "description": "Witness the magnificent Taj Mahal, explore Agra Fort, historic museums, and immerse in Mughal architecture.",
            "image": "tajmahal.jpg",
            "weather": "Moderate",
            "price": 20000.0,
            "duration": 4,
            "package_id": 5,
            "package_name": "Taj Mahal & Agra Tour"
        },
        {
            "id": 6,
            "name": "Darjeeling Tea Gardens",
            "location": "Dholka, Ahmedabad",
            "description": "Walk through lush tea gardens, visit scenic viewpoints, enjoy authentic mountain cuisine, and experience serene beauty.",
            "image": "darjeeling.jpg",
            "weather": "Cold",
            "price": 32000.0,
            "duration": 6,
            "package_id": 6,
            "package_name": "Darjeeling Tea Garden Holiday"
        }
    ]

    matched = []
    for dest in destinations:
        # Filter 1: Weather check (case insensitive)
        if dest["weather"].lower() != weather.lower():
            continue
            
        # Filter 2: Budget check (package price <= user budget)
        if dest["price"] > budget:
            continue
            
        # If matches weather and budget, add to possible matches
        # Calculate a simple scoring logic:
        # Closer duration to target duration is better
        duration_diff = abs(dest["duration"] - duration)
        
        # Add to matched list with score (lower diff = better)
        matched.append((dest, duration_diff))

    # Sort matched by duration difference first, then price descending (better value)
    matched.sort(key=lambda x: (x[1], -x[0]["price"]))

    # Return list of matching destination items
    return [item[0] for item in matched]

def main():
    # Expecting: recommend.py <budget> <duration> <weather>
    if len(sys.argv) < 4:
        print(json.dumps({
            "status": "error",
            "message": "Insufficient parameters. Expected: recommend.py <budget> <duration> <weather>"
        }))
        sys.exit(1)

    try:
        budget = float(sys.argv[1])
        duration = int(sys.argv[2])
        weather = sys.argv[3].strip()
    except ValueError:
        print(json.dumps({
            "status": "error",
            "message": "Invalid argument format. Budget must be float, Duration must be integer."
        }))
        sys.exit(1)

    results = get_recommendations(budget, duration, weather)
    
    if results:
        print(json.dumps({
            "status": "success",
            "data": results
        }))
    else:
        print(json.dumps({
            "status": "error",
            "message": f"No destinations found matching weather: '{weather}' within a budget of ₹{budget:.2f}."
        }))

if __name__ == "__main__":
    main()
