const EASY = 0;
const MEDIUM = 1;
const HARD = 2;
const INSANE = 3;
const DEMON = 4;

const conv = {
    [EASY]: (moves) => moves >= 2 && moves < 6,
    [MEDIUM]: (moves) => moves >= 6 && moves < 10,
    [HARD]: (moves) => moves >= 10 && moves < 15,
    [INSANE]: (moves) => moves >= 15 && moves < 25,
    [DEMON]: (moves) => moves >= 25
};

export async function generate(difficulty) {
    let solved = false;
    let attempts = 0;
    const maxAttempts = 200;
    
    while (!solved && attempts < maxAttempts) {
        try {
            attempts++;
            //console.log(`Attempt ${attempts} to generate level...`);

            const difficultyData = { gendifficulty: difficulty };
            const response = await fetch("game/scripts/autogenerator.php", {
                method: "POST",
                headers: {"Content-Type": "application/json", "Cache-Control": "no-cache"},
                body: JSON.stringify(difficultyData)
            });

            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const responseText = await response.text();
            //console.log("Raw generator response:", responseText);
            let cleanedResponse = responseText;
            if (cleanedResponse.charCodeAt(0) === 0xFEFF) cleanedResponse = cleanedResponse.slice(1);
            
            // Try to extract only the JSON part
            const jsonStart = cleanedResponse.indexOf('{');
            const jsonEnd = cleanedResponse.lastIndexOf('}') + 1;
            
            if (jsonStart === -1 || jsonEnd === -1) continue; //console.error("No valid JSON object found in response");

            cleanedResponse = cleanedResponse.slice(jsonStart, jsonEnd);
            // Remove any non-printable characters
            cleanedResponse = cleanedResponse.replace(/[\x00-\x1F\x7F-\x9F]/g, '');
            //console.log("Cleaned response:", cleanedResponse);

            let result;
            try {result = JSON.parse(cleanedResponse);}
            catch (e) {continue;} // console.error("JSON Parse Error:", {error: e.message, rawResponse: responseText, cleanedResponse: cleanedResponse});
            
            if (!result.success || !result.playground) continue; //console.error("Invalid level data:", result);

            // Vérifier la validité du niveau
            const solverResponse = await fetch("game/scripts/check_gen.php", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify({ playground: result.playground })
            });

            if (!solverResponse.ok) continue; //console.error("Solver HTTP error:", solverResponse.status);

            const solverResult = await solverResponse.json();
            const toReturn = {playground: result.playground, solution: solverResult.output, minmoves: solverResult.output.length}
            //console.log("Solver result:", solverResult);
            
            if (solverResult.success && solverResult.solved) {
                //console.log("Valid level generated!");
                const moves = solverResult.output.length;
                if (conv[difficulty](moves)) {
                    solved = true;
                    return toReturn;
                }
                else continue; //console.log(`Level difficulty mismatch: got ${moves} moves, retrying...`);
            }

            //console.log("Invalid level, retrying...");

        } catch (error) { console.error("Generation error:", error); } // Continuer avec la prochaine tentative au lieu d'échouer immédiatement
    }

    // Si on arrive ici, toutes les tentatives ont échoué
    console.error("Failed to generate level after", maxAttempts, "attempts");
    return null;
}

// Intégration avec HTML :

// import { generate } from 'testGen.js';
// const difficulty = 5;
// document.addEventListener('DOMContentLoaded', () => {
//     generate(difficulty).then(playground => {
//         if (playground) {
//             // Valid content
//         } else {
//             // Failed to generate level
//         }
//     }).catch(error => {
//         // Generation failed
//     });
// });