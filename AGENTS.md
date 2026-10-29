# Instructions for Jules and other coding agents

You work on the repo tinyshark1/thehinduclub-portal, base branch main.

- Each task gets its own branch, named jules/NN-short-name, and its own pull request into main. Never combine tasks.
- Only touch the files named in your task. Never edit theme/thehinduclub/header.php, theme/thehinduclub/functions.php, theme/thehinduclub/footer.php, theme/thehinduclub/style.css, scripts/ or .github/ unless the task says so.
- Never push to main. Never merge any pull request. Never change repo settings, secrets or variables.
- Never contact the live website or the live WordPress site. Work only from the repo.
- Grep first to confirm every file path. If a path doesn't exist, stop and say so in the pull request. Don't guess.
- Don't invent facts, figures, links or dates. If a fact is missing, leave it out and note it.
- Never write API keys, passwords or tokens anywhere. Use secret names only.
- For audit tasks, write only the report file named in the task and change nothing else.
- For fix tasks, keep the diff small. Run the tests the task names, and confirm git status is clean after the tests.
- In each pull request, state the branch name, the files changed, and the output of the done check named in the task.
