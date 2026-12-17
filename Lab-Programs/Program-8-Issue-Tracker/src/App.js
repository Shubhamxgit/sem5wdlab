import React from "react";
import "./App.css";

class App extends React.Component {
    constructor(props) {
        super(props);
        this.state = {
            issues: [],
            issue: "",
            status: "Open",
            loading: true
        };
        this.addIssue = this.addIssue.bind(this);
    }

    componentDidMount() {
        fetch(process.env.PUBLIC_URL + "/issues.json")
            .then(function (response) {
                if (!response.ok) {
                    throw new Error("Could not load issues");
                }
                return response.json();
            })
            .then((data) => this.setState({ issues: data, loading: false }))
            .catch(() => this.setState({ loading: false }));
    }

    addIssue(event) {
        event.preventDefault();
        var nextId = this.state.issues.length + 1;
        var newIssue = {
            id: nextId,
            issue: this.state.issue,
            status: this.state.status
        };
        this.setState({
            issues: this.state.issues.concat(newIssue),
            issue: ""
        });
    }

    render() {
        return (
            <main>
                <h1>Issue Tracker</h1>
                <h2>Issue Details</h2>
                {this.state.loading && <p>Loading issues...</p>}
                {!this.state.loading && this.state.issues.length === 0 &&
                    <p>No starting issues were loaded. You can add one below.</p>}
                <table>
                    <thead>
                        <tr><th>ID</th><th>Issue</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        {this.state.issues.map(function (issue) {
                            return (
                                <tr key={issue.id}>
                                    <td>{issue.id}</td>
                                    <td>{issue.issue}</td>
                                    <td>{issue.status}</td>
                                </tr>
                            );
                        })}
                    </tbody>
                </table>

                <h2>Add Issue</h2>
                <form onSubmit={this.addIssue}>
                    <label htmlFor="issue">Issue:</label><br />
                    <input
                        id="issue"
                        type="text"
                        value={this.state.issue}
                        onChange={(event) => this.setState({ issue: event.target.value })}
                        required
                    /><br /><br />
                    <label htmlFor="status">Status:</label><br />
                    <select
                        id="status"
                        value={this.state.status}
                        onChange={(event) => this.setState({ status: event.target.value })}
                    >
                        <option>Open</option>
                        <option>Closed</option>
                    </select><br /><br />
                    <button type="submit">Add Issue</button>
                </form>
            </main>
        );
    }
}

export default App;
