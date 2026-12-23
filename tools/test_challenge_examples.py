"""Standalone checks for public examples. No Moodle bootstrap or database."""
import json
from pathlib import Path
import unittest


class ExampleTests(unittest.TestCase):
    def test_challenge_examples(self):
        path = Path(__file__).resolve().parents[1] / "local/uckk/data/challenges.json"
        examples = json.loads(path.read_text(encoding="utf8"))["items"]
        self.assertEqual([(e["title"], e["status"]) for e in examples], [
            ("Cartographier une règle invisible", "open"),
            ("Réparer une règle injuste", "open"),
            ("Rendre une idée complexe mémorable", "underreview"),
            ("Connaître → Choisir → Agir → Se souvenir", "archived"),
        ])
        for example in examples:
            self.assertEqual(set(example), {"title", "status", "kind", "summary",
                                            "proofs", "assembly", "archive", "url"})
            self.assertEqual(example["url"], "")
            self.assertEqual(len(example["proofs"]), 4)
            for value in [example["kind"], example["summary"], example["assembly"],
                          example["archive"], *example["proofs"]]:
                self.assertTrue(isinstance(value, str) and value.strip())


if __name__ == "__main__":
    unittest.main()
