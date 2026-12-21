import re
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]


class HydroponicRepoHygieneTests(unittest.TestCase):
    def test_php_files_use_env_and_prepared_statements(self):
        for name in ("login.php", "post_data.php", "view_data.php"):
            src = (ROOT / name).read_text(encoding="utf-8")
            self.assertIn("getenv('DB_PASS')", src)
            self.assertIn("->prepare(", src)
        view_src = (ROOT / "view_data.php").read_text(encoding="utf-8")
        self.assertIn("htmlspecialchars(", view_src)

    def test_firmware_low_water_threshold(self):
        ino_path = ROOT / "hydroponic-iot-monitor.ino"
        if not ino_path.exists():
            self.skipTest("Remote-only firmware file hydroponic-iot-monitor.ino not present in local staging")
        ino = ino_path.read_text(encoding="utf-8")
        self.assertRegex(ino, r"distance\s*(?:<|>=)\s*20")


if __name__ == "__main__":
    unittest.main()
